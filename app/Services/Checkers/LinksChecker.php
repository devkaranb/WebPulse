<?php

namespace App\Services\Checkers;

use App\Services\CategoryResult;
use App\Services\HtmlDocument;
use App\Services\SafeHttp;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;

class LinksChecker
{
    public function __construct(private readonly SafeHttp $http) {}

    public function check(string $homepageUrl, string $htmlBody): CategoryResult
    {
        $document = new HtmlDocument($htmlBody);
        $links = $document->xpath->query('//a[@href]');
        $findings = [];
        $candidates = [];
        $seen = [];
        $homepageHost = strtolower((string) parse_url($homepageUrl, PHP_URL_HOST));

        foreach ($links ?? [] as $link) {
            $href = trim((string) $link->attributes?->getNamedItem('href')?->nodeValue);
            if ($href === '' || str_starts_with($href, '#') || preg_match('/^(mailto|tel|javascript|data|blob):/i', $href)) {
                continue;
            }

            try {
                $absolute = (string) UriResolver::resolve(
                    new Uri($homepageUrl),
                    new Uri($href),
                );
            } catch (\Throwable) {
                continue;
            }

            if (! in_array(strtolower((string) parse_url($absolute, PHP_URL_SCHEME)), ['http', 'https'], true)) {
                continue;
            }
            if (isset($seen[$absolute])) {
                continue;
            }
            $seen[$absolute] = true;

            $candidates[] = [
                'url' => $absolute,
                'internal' => strtolower((string) parse_url($absolute, PHP_URL_HOST)) === $homepageHost,
            ];
        }

        usort($candidates, fn (array $first, array $second): int => (int) $second['internal'] <=> (int) $first['internal']);
        $candidates = array_slice($candidates, 0, (int) config('webpulse.scan.max_links_to_check', 50));
        $checked = 0;

        foreach ($candidates as $candidate) {
            $absolute = $candidate['url'];
            try {
                $response = $this->http->head($absolute);
                if (in_array($response->status, [405, 501], true)) {
                    $response = $this->http->get($absolute);
                }

                if (in_array($response->status, [404, 410], true)) {
                    $findings[] = [
                        'key' => 'links.broken.'.substr(hash('sha256', $absolute), 0, 12),
                        'severity' => 'medium',
                        'status' => 'fail',
                        'title' => 'Broken homepage link',
                        'detail' => 'A homepage link returned HTTP '.$response->status.'.',
                        'evidence' => ['url' => $absolute, 'status' => $response->status],
                    ];
                    $checked++;
                } elseif ($response->status >= 200 && $response->status < 400) {
                    $findings[] = [
                        'key' => 'links.checked.'.substr(hash('sha256', $absolute), 0, 12),
                        'severity' => 'info',
                        'status' => 'pass',
                        'title' => 'Homepage link responded',
                        'detail' => 'The homepage link returned HTTP '.$response->status.'.',
                    ];
                    $checked++;
                } else {
                    $findings[] = [
                        'key' => 'links.unavailable.'.substr(hash('sha256', $absolute), 0, 12),
                        'severity' => 'info',
                        'status' => 'not_checked',
                        'title' => 'Homepage link could not be verified',
                        'detail' => 'The linked page returned HTTP '.$response->status.', so its link status is not checked.',
                    ];
                }
            } catch (\Throwable $exception) {
                logger()->warning('Homepage link check could not complete.', [
                    'exception' => $exception::class,
                ]);
                $findings[] = [
                    'key' => 'links.unavailable.'.substr(hash('sha256', $absolute), 0, 12),
                    'severity' => 'info',
                    'status' => 'not_checked',
                    'title' => 'Homepage link could not be verified',
                    'detail' => 'The request could not be completed safely, so this link is not checked.',
                ];
            }
        }

        if ($candidates === []) {
            return CategoryResult::checked('links', 100, [[
                'key' => 'links.no-http-links',
                'severity' => 'info',
                'status' => 'pass',
                'title' => 'No homepage links found',
                'detail' => 'There were no HTTP links on the homepage to verify.',
            ]]);
        }

        if ($checked === 0) {
            return CategoryResult::notChecked('links', 'No homepage links could be checked safely.');
        }

        $broken = count(array_filter($findings, fn (array $finding): bool => ($finding['status'] ?? null) === 'fail'));
        $score = (int) round(($checked - $broken) / $checked * 100);

        return CategoryResult::checked('links', $score, $findings);
    }
}
