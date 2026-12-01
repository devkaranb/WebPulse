<?php

namespace App\Services\Checkers;

use App\Services\CategoryResult;
use App\Services\HtmlDocument;
use App\Services\SafeHttp;
use App\Services\SafeResponse;
use App\Services\TlsCertificateInspector;

class SecurityChecker
{
    public function __construct(
        private readonly TlsCertificateInspector $tls,
        private readonly SafeHttp $http,
    ) {}

    public function check(SafeResponse $response, ?string $originalUrl = null): CategoryResult
    {
        $findings = [];
        $score = 100;
        $originalUrl ??= $response->url;
        $originalScheme = strtolower((string) parse_url($originalUrl, PHP_URL_SCHEME));
        $finalScheme = strtolower((string) parse_url($response->url, PHP_URL_SCHEME));

        if ($originalScheme !== 'https') {
            if ($finalScheme === 'https' && $response->redirects !== []) {
                $findings[] = $this->finding('security.http-redirects-to-https', 'info', 'HTTP redirects to HTTPS', 'The homepage redirect chain ends on HTTPS.');
            } else {
                $score -= 35;
                $findings[] = $this->finding('security.https', 'high', 'Homepage is not using HTTPS', 'Serve the site over HTTPS and redirect HTTP requests to the secure URL.');
            }
        } else {
            $this->checkHttpRedirect($originalUrl, $findings, $score);
        }

        if ($finalScheme === 'https') {
            $this->checkCertificate($originalUrl, $findings, $score);
            $this->checkHeader(
                $response->header('strict-transport-security'),
                'security.hsts',
                'medium',
                'HTTP Strict Transport Security is missing',
                'Add an HSTS policy after confirming HTTPS works across the site.',
                12,
                $findings,
                $score,
            );
        }

        foreach ([
            'content-security-policy' => ['security.content-security-policy', 'Security policy header is missing', 'Add a Content-Security-Policy header that matches the site resources.', 15],
            'x-content-type-options' => ['security.x-content-type-options', 'MIME-sniffing protection is missing', 'Set X-Content-Type-Options to nosniff.', 10],
            'referrer-policy' => ['security.referrer-policy', 'Referrer policy is missing', 'Set a Referrer-Policy that limits cross-origin referrer data.', 8],
        ] as $header => [$key, $title, $detail, $penalty]) {
            $this->checkHeader($response->header($header), $key, 'medium', $title, $detail, $penalty, $findings, $score);
        }

        $contentSecurityPolicy = strtolower((string) $response->header('content-security-policy'));
        if ($response->header('x-frame-options') === null && ! str_contains($contentSecurityPolicy, 'frame-ancestors')) {
            $this->addFinding($findings, $score, 'security.frame-options', 'low', 'Clickjacking protection is missing', 'Set X-Frame-Options or a frame-ancestors policy.', 8);
        }

        $html = new HtmlDocument($response->body);
        $mixedContentCount = 0;
        $resourceNodes = $html->xpath->query('//img[@src] | //script[@src] | //iframe[@src] | //frame[@src] | //source[@src] | //audio[@src] | //video[@src or @poster] | //object[@data] | //embed[@src] | //link[@href]');
        foreach ($resourceNodes ?? [] as $node) {
            if ($node->nodeName === 'link'
                && ! preg_match('/\b(stylesheet|icon|preload|modulepreload|manifest)\b/i', (string) $node->attributes?->getNamedItem('rel')?->nodeValue)) {
                continue;
            }

            $attributes = $node->nodeName === 'link' ? ['href'] : ['src', 'poster', 'data'];
            foreach ($attributes as $attribute) {
                $value = trim((string) $node->attributes?->getNamedItem($attribute)?->nodeValue);
                if ($value !== '' && preg_match('~^http://~i', $value)) {
                    $mixedContentCount++;
                }
            }
        }
        if ($mixedContentCount > 0) {
            $this->addFinding(
                $findings,
                $score,
                'security.mixed-content',
                'high',
                'Insecure HTTP resources were found',
                $mixedContentCount.' homepage resource reference(s) use HTTP instead of HTTPS.',
                20,
                ['count' => $mixedContentCount],
            );
        }

        foreach (['server' => 'Server header exposes software details', 'x-powered-by' => 'X-Powered-By header exposes implementation details'] as $header => $title) {
            $value = $response->header($header);
            if ($value !== null && trim($value) !== '') {
                $findings[] = $this->finding(
                    'security.exposed-'.$header,
                    'low',
                    $title,
                    'Consider removing or reducing this response header.',
                    ['value' => mb_substr(trim($value), 0, 200)],
                );
                $score -= 3;
            }
        }

        return CategoryResult::checked('security', $score, $findings);
    }

    /**
     * @param  list<array<string, mixed>>  $findings
     */
    private function checkCertificate(string $url, array &$findings, int &$score): void
    {
        try {
            $certificate = $this->tls->inspect($url);
            $daysRemaining = (int) floor(($certificate['valid_to'] - now()->timestamp) / 86400);
            $expiryThreshold = (int) config('webpulse.scan.certificate_expiry_warning_days', 30);

            if (! $certificate['valid']) {
                $this->addFinding(
                    $findings,
                    $score,
                    'security.certificate-invalid',
                    'high',
                    'TLS certificate could not be validated',
                    'The certificate trust, hostname, or validity period did not pass verification.',
                    35,
                );
            }

            if ($daysRemaining <= $expiryThreshold) {
                $this->addFinding(
                    $findings,
                    $score,
                    'security.certificate-expiry',
                    $daysRemaining < 0 ? 'high' : 'medium',
                    $daysRemaining < 0 ? 'TLS certificate has expired' : 'TLS certificate expires soon',
                    $daysRemaining < 0
                        ? 'The validated TLS certificate has expired.'
                        : 'The validated TLS certificate expires in '.$daysRemaining.' day(s).',
                    $daysRemaining < 0 ? 35 : 12,
                    ['days_remaining' => $daysRemaining],
                );
            }
        } catch (\Throwable $exception) {
            logger()->info('TLS certificate check was unavailable.', [
                'exception' => $exception::class,
            ]);
            $findings[] = $this->finding(
                'security.certificate-not-checked',
                'info',
                'TLS certificate not checked',
                'The certificate could not be safely validated from this scan environment.',
                null,
                'not_checked',
            );
        }
    }

    /**
     * @param  list<array<string, mixed>>  $findings
     */
    private function checkHttpRedirect(string $httpsUrl, array &$findings, int &$score): void
    {
        $host = strtolower((string) parse_url($httpsUrl, PHP_URL_HOST));
        if ($host === '') {
            return;
        }

        try {
            $response = $this->http->head('http://'.$host.'/');
            if (in_array($response->status, [405, 501], true)) {
                $response = $this->http->get('http://'.$host.'/');
            }
        } catch (\Throwable $exception) {
            logger()->info('HTTP-to-HTTPS redirect check was unavailable.', [
                'exception' => $exception::class,
            ]);
            $findings[] = $this->finding(
                'security.http-redirect-not-checked',
                'info',
                'HTTP redirect not checked',
                'The HTTP endpoint could not be safely reached to verify its redirect behavior.',
                null,
                'not_checked',
            );

            return;
        }

        $finalScheme = strtolower((string) parse_url($response->url, PHP_URL_SCHEME));
        if ($response->status >= 200
            && $response->status < 400
            && $finalScheme === 'https'
            && $response->redirects !== []) {
            $findings[] = $this->finding(
                'security.http-redirects-to-https',
                'info',
                'HTTP redirects to HTTPS',
                'A request to the HTTP homepage ends on HTTPS.',
            );

            return;
        }

        if ($response->status >= 400) {
            $findings[] = $this->finding(
                'security.http-redirect-not-checked',
                'info',
                'HTTP redirect not checked',
                'The HTTP endpoint returned an error before redirect behavior could be confirmed.',
                ['status' => $response->status],
                'not_checked',
            );

            return;
        }

        $this->addFinding(
            $findings,
            $score,
            'security.http-does-not-redirect',
            'medium',
            'HTTP does not redirect to HTTPS',
            'Configure the HTTP homepage to redirect visitors to its HTTPS URL.',
            15,
        );
    }

    /**
     * @param  list<array<string, mixed>>  $findings
     */
    private function checkHeader(
        ?string $value,
        string $key,
        string $severity,
        string $title,
        string $detail,
        int $penalty,
        array &$findings,
        int &$score,
    ): void {
        if ($value === null || trim($value) === '') {
            $this->addFinding($findings, $score, $key, $severity, $title, $detail, $penalty);
        }
    }

    /**
     * @param  list<array<string, mixed>>  $findings
     * @param  array<string, mixed>|null  $evidence
     */
    private function addFinding(
        array &$findings,
        int &$score,
        string $key,
        string $severity,
        string $title,
        string $detail,
        int $penalty,
        ?array $evidence = null,
    ): void {
        $findings[] = $this->finding($key, $severity, $title, $detail, $evidence);
        $score -= $penalty;
    }

    /**
     * @param  array<string, mixed>|null  $evidence
     * @return array<string, mixed>
     */
    private function finding(
        string $key,
        string $severity,
        string $title,
        string $detail,
        ?array $evidence = null,
        ?string $status = null,
    ): array {
        return [
            'key' => $key,
            'severity' => $severity,
            'status' => $status ?? ($severity === 'info' ? 'info' : null),
            'title' => $title,
            'detail' => $detail,
            'evidence' => $evidence,
        ];
    }
}
