<?php

namespace App\Services\Checkers;

use App\Services\CategoryResult;
use App\Services\HtmlDocument;
use App\Services\SafeHttp;
use App\Services\SafeResponse;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;

class SeoChecker
{
    public function __construct(private readonly SafeHttp $http) {}

    public function check(SafeResponse $response): CategoryResult
    {
        $html = new HtmlDocument($response->body);
        $findings = [];
        $score = 100;

        $this->checkPresent($html->firstText('//title'), 'seo.title', 'high', 'Page title is missing', 'Add a descriptive title element to the homepage.', 20, $score, $findings);
        $this->checkPresent($html->meta('description'), 'seo.description', 'medium', 'Meta description is missing', 'Add a concise meta description for search results.', 12, $score, $findings);

        $headings = $html->xpath->query('//h1');
        $headingCount = $headings?->length ?? 0;
        if ($headingCount === 0) {
            $this->addFinding($findings, $score, 'seo.h1-missing', 'medium', 'Main heading is missing', 'Add one clear H1 heading describing the page.', 12);
        } elseif ($headingCount > 1) {
            $this->addFinding($findings, $score, 'seo.h1-multiple', 'low', 'Multiple H1 headings found', 'Use a single primary H1 heading on the homepage.', 5);
        }

        $this->checkPresent($html->meta('viewport'), 'seo.viewport', 'medium', 'Viewport metadata is missing', 'Add a responsive viewport meta tag.', 8, $score, $findings);

        $canonical = $html->xpath->query('//link[contains(concat(" ", normalize-space(translate(@rel,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")), " "), " canonical ")]/@href')?->item(0)?->nodeValue;
        $this->checkPresent(is_string($canonical) ? trim($canonical) : null, 'seo.canonical', 'low', 'Canonical URL is missing', 'Set a canonical URL to identify the preferred page address.', 4, $score, $findings);

        if (! $html->firstText('/html/@lang')) {
            $this->addFinding($findings, $score, 'seo.html-lang', 'low', 'HTML language is missing', 'Set a valid lang attribute on the root html element.', 4);
        }

        foreach ([
            ['property', 'og:title', 'seo.open-graph-title', 'Open Graph title is missing'],
            ['property', 'og:description', 'seo.open-graph-description', 'Open Graph description is missing'],
            ['name', 'twitter:card', 'seo.twitter-card', 'Twitter card metadata is missing'],
            ['name', 'twitter:title', 'seo.twitter-title', 'Twitter title is missing'],
            ['name', 'twitter:description', 'seo.twitter-description', 'Twitter description is missing'],
        ] as [$attribute, $name, $key, $title]) {
            if (! $this->metaAttribute($html, $attribute, $name)) {
                $this->addFinding($findings, $score, $key, 'low', $title, 'Add social sharing metadata with an accurate title and description.', 3);
            }
        }

        $robots = strtolower((string) $html->meta('robots'));
        if (str_contains($robots, 'noindex') || str_contains($robots, 'nofollow')) {
            $this->addFinding($findings, $score, 'seo.robots-restrictive', 'high', 'Robots metadata restricts indexing or crawling', 'Remove noindex or nofollow directives if this public page should appear in search results and be crawled.', 15);
        } elseif ($robots === '') {
            $findings[] = $this->finding('seo.robots-meta', 'info', 'No robots meta directive', 'No page-level robots meta directive was found; crawler behavior may be controlled by robots.txt.');
        }

        $images = $html->xpath->query('//img');
        $imageCount = $images?->length ?? 0;
        $missingAlt = 0;
        foreach ($images ?? [] as $image) {
            $alt = $image->attributes?->getNamedItem('alt');
            if ($alt === null || trim($alt->nodeValue ?? '') === '') {
                $missingAlt++;
            }
        }
        if ($missingAlt > 0) {
            $penalty = min(12, (int) ceil($missingAlt / max(1, $imageCount) * 12));
            $findings[] = $this->finding(
                'seo.image-alt',
                'medium',
                'Images are missing alternative text',
                $missingAlt.' of '.$imageCount.' homepage images have no non-empty alt text.',
                ['images' => $imageCount, 'missing_alt' => $missingAlt],
            );
            $score -= $penalty;
        }

        $jsonLdNodes = $html->xpath->query('//script[translate(@type,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="application/ld+json"]');
        $validJsonLd = false;
        foreach ($jsonLdNodes ?? [] as $node) {
            $decoded = json_decode((string) $node->textContent);
            if (json_last_error() === JSON_ERROR_NONE && (is_object($decoded) || is_array($decoded))) {
                $validJsonLd = true;
                break;
            }
        }
        if (! $validJsonLd) {
            $this->addFinding($findings, $score, 'seo.structured-data', 'low', 'Valid JSON-LD was not found', 'Add valid JSON-LD structured data where it accurately describes this page.', 3);
        }

        $robots = $this->checkResource(
            $response->url,
            '/robots.txt',
            'seo.robots-txt',
            'robots.txt was not found',
            $findings,
            $score,
        );
        $sitemapFromRobots = $robots && $robots->status >= 200 && $robots->status < 300
            ? $this->inspectRobots($robots->body, $findings, $score)
            : null;

        $sitemap = $this->checkResource(
            $response->url,
            '/sitemap.xml',
            'seo.sitemap',
            'sitemap.xml was not found',
            $findings,
            $score,
        );
        if ($sitemap && $sitemap->status >= 200 && $sitemap->status < 300) {
            $this->inspectSitemap($sitemap->body, $findings, $score);
        }

        if ($sitemapFromRobots !== null) {
            try {
                $standardSitemapUrl = (string) UriResolver::resolve(new Uri($response->url), new Uri('/sitemap.xml'));
                $customSitemapUrl = (string) UriResolver::resolve(new Uri($response->url), new Uri($sitemapFromRobots));
                if ($customSitemapUrl !== $standardSitemapUrl) {
                    $customSitemap = $this->checkResource(
                        $response->url,
                        $sitemapFromRobots,
                        'seo.robots-sitemap',
                        'The sitemap referenced by robots.txt was not found',
                        $findings,
                        $score,
                    );
                    if ($customSitemap && $customSitemap->status >= 200 && $customSitemap->status < 300) {
                        $this->inspectSitemap($customSitemap->body, $findings, $score, 'seo.robots-sitemap');
                    }
                }
            } catch (\Throwable) {
                $findings[] = $this->finding(
                    'seo.robots-sitemap.not-checked',
                    'info',
                    'Not checked',
                    'The sitemap URL declared in robots.txt could not be resolved safely.',
                    null,
                    'not_checked',
                );
            }
        }

        $favicon = $html->xpath->query('//link[contains(concat(" ", normalize-space(translate(@rel,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")), " "), " icon ")]/@href')?->item(0)?->nodeValue;
        $this->checkResource(
            $response->url,
            is_string($favicon) && trim($favicon) !== '' ? trim($favicon) : '/favicon.ico',
            'seo.favicon',
            'A favicon could not be found',
            $findings,
            $score,
        );

        return CategoryResult::checked('seo', $score, $findings);
    }

    /**
     * @param  list<array<string, mixed>>  $findings
     */
    private function checkPresent(
        ?string $value,
        string $key,
        string $severity,
        string $title,
        string $detail,
        int $penalty,
        int &$score,
        array &$findings,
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

    private function metaAttribute(HtmlDocument $html, string $attribute, string $value): ?string
    {
        $query = '//meta[translate(@'.$attribute.', "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz")="'.strtolower($value).'"]/@content';
        $content = trim((string) $html->xpath->query($query)?->item(0)?->nodeValue);

        return $content === '' ? null : $content;
    }

    /**
     * @param  list<array<string, mixed>>  $findings
     */
    private function checkResource(
        string $baseUrl,
        string $resource,
        string $key,
        string $title,
        array &$findings,
        int &$score,
    ): ?SafeResponse {
        try {
            $resourceUrl = (string) UriResolver::resolve(new Uri($baseUrl), new Uri($resource));
            $response = $this->http->get($resourceUrl);

            if ($response->status >= 200 && $response->status < 400) {
                return $response;
            }

            if ($response->status === 404 || $response->status === 410) {
                $this->addFinding($findings, $score, $key, 'low', $title, 'The homepage resource returned HTTP '.$response->status.'.', 2);

                return $response;
            }

            $findings[] = $this->finding($key.'.not-checked', 'info', 'Not checked', 'The resource returned HTTP '.$response->status.' and its availability could not be confirmed.', ['status' => $response->status], 'not_checked');

            return $response;
        } catch (\Throwable $exception) {
            logger()->info('SEO resource check was unavailable.', [
                'resource' => $key,
                'exception' => $exception::class,
            ]);
            $findings[] = $this->finding($key.'.not-checked', 'info', 'Not checked', 'The resource could not be checked safely.', null, 'not_checked');

            return null;
        }
    }

    /**
     * @param  list<array<string, mixed>>  $findings
     */
    private function inspectRobots(string $body, array &$findings, int &$score): ?string
    {
        $agent = '';
        $sitemap = null;
        foreach (preg_split('/\r\n|\r|\n/', $body) ?: [] as $line) {
            $line = trim((string) preg_replace('/#.*/', '', $line));
            if ($line === '') {
                continue;
            }

            if (preg_match('/^user-agent\s*:\s*(.+)$/i', $line, $matches)) {
                $agent = strtolower(trim($matches[1]));

                continue;
            }

            if (preg_match('/^disallow\s*:\s*(\/\*?)\s*$/i', $line, $matches)
                && in_array($agent, ['*', 'webpulsebot'], true)) {
                $this->addFinding(
                    $findings,
                    $score,
                    'seo.robots-block-all',
                    'high',
                    'robots.txt blocks the entire site',
                    'A robots.txt rule disallows crawling the homepage for '.$agent.'.',
                    12,
                );
                break;
            }

            if ($sitemap === null && preg_match('/^sitemap\s*:\s*(\S+)$/i', $line, $matches)) {
                $sitemap = trim($matches[1]);
            }
        }

        return $sitemap;
    }

    /**
     * @param  list<array<string, mixed>>  $findings
     */
    private function inspectSitemap(
        string $body,
        array &$findings,
        int &$score,
        string $key = 'seo.sitemap',
    ): void {
        $document = new \DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $validXml = $document->loadXML($body, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (! $validXml || ! in_array($document->documentElement?->localName, ['urlset', 'sitemapindex'], true)) {
            $this->addFinding($findings, $score, $key.'.invalid', 'medium', 'Sitemap XML is invalid', 'Return a well-formed sitemap document with a urlset or sitemapindex root element.', 5);
        }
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
