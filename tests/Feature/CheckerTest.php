<?php

namespace Tests\Feature;

use App\Services\Checkers\LinksChecker;
use App\Services\Checkers\MobileChecker;
use App\Services\Checkers\PageSpeedChecker;
use App\Services\Checkers\SecurityChecker;
use App\Services\Checkers\SeoChecker;
use App\Services\SafeHttp;
use App\Services\SafeResponse;
use App\Services\TlsCertificateInspector;
use App\Services\UrlGuard;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CheckerTest extends TestCase
{
    public function test_seo_checker_checks_metadata_and_safe_homepage_resources(): void
    {
        Http::fake(function (Request $request) {
            $path = parse_url($request->url(), PHP_URL_PATH);

            return match ($path) {
                '/robots.txt' => Http::response("User-agent: *\nAllow: /\nSitemap: https://example.com/sitemap.xml", 200),
                '/sitemap.xml' => Http::response('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>', 200),
                default => Http::response('', 200),
            };
        });
        $response = new SafeResponse(
            200,
            ['Content-Type' => ['text/html']],
            '<html lang="en"><head><title>Example</title><meta name="description" content="A site"><meta name="viewport" content="width=device-width"><link rel="canonical" href="https://example.com/"><meta property="og:title" content="Example"><meta property="og:description" content="A site"><meta name="twitter:card" content="summary"><meta name="twitter:title" content="Example"><meta name="twitter:description" content="A site"><script type="application/ld+json">{"@type":"WebSite"}</script><link rel="icon" href="/favicon.ico"></head><body><h1>Example</h1><img src="/image.png" alt="Example image"></body></html>',
            'https://example.com/',
        );

        $result = (new SeoChecker(new SafeHttp($this->publicDnsGuard())))->check($response);

        $this->assertSame('checked', $result->status);
        $this->assertSame(100, $result->score);
        $this->assertSame(['seo.robots-meta'], array_column($result->findings, 'key'));
        Http::assertSent(fn (Request $request): bool => in_array(parse_url($request->url(), PHP_URL_PATH), ['/robots.txt', '/sitemap.xml', '/favicon.ico'], true));
    }

    public function test_seo_checker_reports_robots_disallow_and_invalid_sitemap(): void
    {
        Http::fake(function (Request $request) {
            return match (parse_url($request->url(), PHP_URL_PATH)) {
                '/robots.txt' => Http::response("User-agent: *\nDisallow: /", 200),
                '/sitemap.xml' => Http::response('<not-a-sitemap>bad</not-a-sitemap>', 200),
                default => Http::response('', 200),
            };
        });
        $response = new SafeResponse(
            200,
            ['Content-Type' => ['text/html']],
            '<html lang="en"><head><title>Example</title><meta name="description" content="A site"><meta name="viewport" content="width=device-width"><link rel="canonical" href="https://example.com/"></head><body><h1>Example</h1></body></html>',
            'https://example.com/',
        );

        $result = (new SeoChecker(new SafeHttp($this->publicDnsGuard())))->check($response);

        $keys = array_column($result->findings, 'key');
        $this->assertContains('seo.robots-block-all', $keys);
        $this->assertContains('seo.sitemap.invalid', $keys);
    }

    public function test_links_checker_uses_safe_http_and_records_a_real_broken_link_response(): void
    {
        Http::fake([
            '*' => Http::response('', 404),
        ]);
        $guard = new class extends UrlGuard
        {
            protected function resolve(string $host): array
            {
                return ['93.184.216.34'];
            }
        };

        $result = (new LinksChecker(new SafeHttp($guard)))->check(
            'https://example.com/',
            '<html><body><a href="/missing">Broken page</a></body></html>',
        );

        $this->assertSame('checked', $result->status);
        $this->assertSame(0, $result->score);
        $this->assertSame('fail', $result->findings[0]['status']);
        Http::assertSent(fn ($request): bool => str_contains($request->url(), 'example.com/missing'));
    }

    public function test_links_checker_prioritizes_internal_links_and_caps_requests_at_fifty(): void
    {
        Http::fake(['*' => Http::response('', 200)]);
        $html = '<html><body><a href="https://outside.example/page">External first</a>';
        for ($index = 1; $index <= 50; $index++) {
            $html .= '<a href="/page-'.$index.'">Internal '.$index.'</a>';
        }
        $html .= '</body></html>';

        $result = (new LinksChecker(new SafeHttp($this->publicDnsGuard())))->check('https://example.com/', $html);

        $this->assertSame('checked', $result->status);
        Http::assertSentCount(50);
        Http::assertSent(fn (Request $request): bool => parse_url($request->url(), PHP_URL_HOST) === 'example.com');
        Http::assertNotSent(fn (Request $request): bool => parse_url($request->url(), PHP_URL_HOST) === 'outside.example');
    }

    public function test_links_checker_does_not_fetch_unsafe_private_targets(): void
    {
        Http::fake(['*' => Http::response('', 200)]);
        $html = '<html><body><a href="/safe">Safe</a><a href="http://127.0.0.1/admin">Private</a></body></html>';

        $result = (new LinksChecker(new SafeHttp($this->publicDnsGuard())))->check('https://example.com/', $html);

        $this->assertSame('checked', $result->status);
        $this->assertContains('not_checked', array_column($result->findings, 'status'));
        Http::assertSentCount(1);
        Http::assertNotSent(fn (Request $request): bool => str_contains($request->url(), '127.0.0.1'));
    }

    public function test_mobile_checker_reports_viewport_zoom_restrictions(): void
    {
        $result = app(MobileChecker::class)->check(new SafeResponse(
            200,
            ['Content-Type' => ['text/html']],
            '<html><head><meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"></head><body><main>Content</main></body></html>',
            'https://example.com/',
        ));

        $this->assertSame('checked', $result->status);
        $this->assertContains('mobile.zoom-disabled', array_column($result->findings, 'key'));
    }

    public function test_security_checker_reports_mixed_content_and_exposed_headers(): void
    {
        $tls = new class extends TlsCertificateInspector
        {
            public function __construct() {}

            public function inspect(string $url): array
            {
                return ['valid' => true, 'valid_from' => now()->subDay()->timestamp, 'valid_to' => now()->addYear()->timestamp];
            }
        };
        $response = new SafeResponse(
            200,
            [
                'Content-Type' => ['text/html'],
                'Strict-Transport-Security' => ['max-age=31536000'],
                'Content-Security-Policy' => ["default-src 'self'"],
                'X-Content-Type-Options' => ['nosniff'],
                'Referrer-Policy' => ['strict-origin-when-cross-origin'],
                'X-Frame-Options' => ['DENY'],
                'Server' => ['example-server/1.0'],
            ],
            '<html><body><img src="http://cdn.example.com/image.png"></body></html>',
            'https://example.com/',
        );

        $http = $this->safeHttpWithRedirect();
        $result = (new SecurityChecker($tls, $http))->check($response, 'https://example.com/');

        $keys = array_column($result->findings, 'key');
        $this->assertContains('security.mixed-content', $keys);
        $this->assertContains('security.exposed-server', $keys);
        $this->assertNotContains('security.certificate-not-checked', $keys);
        $this->assertSame('http://example.com/', $http->requestedUrl);
    }

    public function test_security_checker_reports_a_certificate_that_fails_validation(): void
    {
        $tls = new class extends TlsCertificateInspector
        {
            public function __construct() {}

            public function inspect(string $url): array
            {
                return ['valid' => false, 'valid_from' => now()->subDay()->timestamp, 'valid_to' => now()->addYear()->timestamp];
            }
        };
        $response = new SafeResponse(
            200,
            [
                'Strict-Transport-Security' => ['max-age=31536000'],
                'Content-Security-Policy' => ["default-src 'self'"],
                'X-Content-Type-Options' => ['nosniff'],
                'Referrer-Policy' => ['strict-origin-when-cross-origin'],
                'X-Frame-Options' => ['DENY'],
            ],
            '<html><body>Secure page</body></html>',
            'https://example.com/',
        );

        $result = (new SecurityChecker($tls, $this->safeHttpWithRedirect()))->check($response, 'https://example.com/');

        $this->assertContains('security.certificate-invalid', array_column($result->findings, 'key'));
    }

    public function test_security_checker_reports_when_http_does_not_redirect_to_https(): void
    {
        $tls = new class extends TlsCertificateInspector
        {
            public function __construct() {}

            public function inspect(string $url): array
            {
                return ['valid' => true, 'valid_from' => now()->subDay()->timestamp, 'valid_to' => now()->addYear()->timestamp];
            }
        };
        $response = new SafeResponse(200, [], '<html>Secure page</html>', 'https://example.com/');

        $result = (new SecurityChecker($tls, $this->safeHttpWithRedirect(false)))->check($response, 'https://example.com/');

        $this->assertContains('security.http-does-not-redirect', array_column($result->findings, 'key'));
    }

    public function test_pagespeed_is_not_checked_without_an_api_key(): void
    {
        config(['webpulse.pagespeed.api_key' => null]);

        $result = app(PageSpeedChecker::class)->check('https://example.com/', 'performance');

        $this->assertSame('not_checked', $result->status);
        $this->assertSame('Google PageSpeed Insights API key is not configured.', $result->reason);
    }

    public function test_pagespeed_fetches_both_categories_once_and_extracts_metrics(): void
    {
        config([
            'webpulse.pagespeed.api_key' => 'test-key',
            'webpulse.pagespeed.max_requests_per_hour' => 60,
        ]);
        Http::fake(['*' => Http::response($this->pageSpeedPayload(), 200)]);
        $checker = app(PageSpeedChecker::class);

        $performance = $checker->check('https://example.com/', 'performance');
        $accessibility = $checker->check('https://example.com/', 'accessibility');

        $this->assertSame(82, $performance->score);
        $this->assertSame('1.2 s', $performance->metadata['First contentful paint']);
        $this->assertSame(74, $accessibility->score);
        $this->assertSame('accessibility', $accessibility->category);
        $this->assertCount(1, $accessibility->findings);
        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request): bool => substr_count($request->url(), 'category=') === 2);
    }

    public function test_pagespeed_retries_one_server_error(): void
    {
        config(['webpulse.pagespeed.api_key' => 'test-key']);
        Http::fakeSequence()
            ->push(['error' => 'temporary'], 503)
            ->push($this->pageSpeedPayload(), 200);

        $result = app(PageSpeedChecker::class)->check('https://retry.example/', 'performance');

        $this->assertSame(82, $result->score);
        Http::assertSentCount(2);
    }

    public function test_pagespeed_hourly_safety_valve_prevents_requests_over_the_limit(): void
    {
        config([
            'webpulse.pagespeed.api_key' => 'test-key',
            'webpulse.pagespeed.max_requests_per_hour' => 1,
        ]);
        Http::fake(['*' => Http::response($this->pageSpeedPayload(), 200)]);
        $checker = app(PageSpeedChecker::class);

        $first = $checker->check('https://first.example/', 'performance');
        $second = $checker->check('https://second.example/', 'performance');

        $this->assertSame('checked', $first->status);
        $this->assertSame('not_checked', $second->status);
        $this->assertSame('The hourly PageSpeed request limit has been reached.', $second->reason);
        Http::assertSentCount(1);
    }

    private function publicDnsGuard(): UrlGuard
    {
        return new class extends UrlGuard
        {
            protected function resolve(string $host): array
            {
                return ['93.184.216.34'];
            }
        };
    }

    private function safeHttpWithRedirect(bool $redirects = true): SafeHttp
    {
        return new class($redirects) extends SafeHttp
        {
            public string $requestedUrl = '';

            public function __construct(private readonly bool $redirects) {}

            public function head(string $url): SafeResponse
            {
                $this->requestedUrl = $url;
                $target = 'https://'.(string) parse_url($url, PHP_URL_HOST).'/';

                return $this->redirects
                    ? new SafeResponse(200, [], '', $target, [['status' => 301, 'from' => $url, 'to' => $target]])
                    : new SafeResponse(200, [], '', $url);
            }

            public function get(string $url): SafeResponse
            {
                return $this->head($url);
            }
        };
    }

    private function pageSpeedPayload(): array
    {
        return [
            'lighthouseResult' => [
                'categories' => [
                    'performance' => ['score' => 0.82],
                    'accessibility' => ['score' => 0.74],
                ],
                'audits' => [
                    'first-contentful-paint' => ['displayValue' => '1.2 s'],
                    'color-contrast' => [
                        'score' => 0.5,
                        'scoreDisplayMode' => 'numeric',
                        'title' => 'Text contrast is low',
                        'description' => 'Improve contrast on text.',
                        'displayValue' => '12 elements',
                    ],
                ],
            ],
        ];
    }
}
