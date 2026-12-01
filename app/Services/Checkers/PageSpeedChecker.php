<?php

namespace App\Services\Checkers;

use App\Services\CategoryResult;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PageSpeedChecker
{
    /**
     * @var array<string, array<string, mixed>|string>
     */
    private array $responses = [];

    public function check(string $url, string $category): CategoryResult
    {
        if (! in_array($category, ['performance', 'accessibility'], true)) {
            return CategoryResult::notChecked($category, 'PageSpeed is only configured for performance and accessibility.');
        }

        $apiKey = (string) config('webpulse.pagespeed.api_key', '');
        if ($apiKey === '') {
            return CategoryResult::notChecked($category, 'Google PageSpeed Insights API key is not configured.');
        }

        $payload = $this->responseFor($url, $apiKey);
        if (is_string($payload)) {
            return CategoryResult::notChecked($category, $payload);
        }

        $categoryData = data_get($payload, 'lighthouseResult.categories.'.$category);
        $score = is_array($categoryData) ? ($categoryData['score'] ?? null) : null;
        if (! is_numeric($score)) {
            return CategoryResult::notChecked($category, 'Google PageSpeed Insights did not return a category score.');
        }

        $findings = [];
        $audits = data_get($payload, 'lighthouseResult.audits', []);
        foreach (array_slice(is_array($audits) ? $audits : [], 0, 100, true) as $id => $audit) {
            if (! is_array($audit)
                || ! is_numeric($audit['score'] ?? null)
                || (float) $audit['score'] >= 0.9
                || ! in_array($audit['scoreDisplayMode'] ?? 'numeric', ['numeric', 'metricSavings'], true)) {
                continue;
            }

            $auditId = preg_replace('/[^a-zA-Z0-9._-]/', '', (string) $id);
            if ($auditId === '') {
                continue;
            }

            $findings[] = [
                'key' => $category.'.psi.'.$auditId,
                'severity' => (float) $audit['score'] < 0.5 ? 'high' : 'medium',
                'title' => mb_substr(trim(strip_tags((string) ($audit['title'] ?? 'PageSpeed audit needs attention'))), 0, 255),
                'detail' => mb_substr(trim(strip_tags((string) ($audit['description'] ?? 'Review this PageSpeed finding.'))), 0, 4000),
                'evidence' => [
                    'audit' => $auditId,
                    'display_value' => mb_substr(trim(strip_tags((string) ($audit['displayValue'] ?? ''))), 0, 500),
                ],
            ];
        }

        $metadata = $category === 'performance'
            ? $this->performanceMetrics(data_get($payload, 'lighthouseResult.audits', []))
            : [];

        return CategoryResult::checked(
            $category,
            (int) round((float) $score * 100),
            array_slice($findings, 0, 20),
            $metadata,
        );
    }

    /**
     * @return array<string, mixed>|string
     */
    private function responseFor(string $url, string $apiKey): array|string
    {
        $cacheKey = hash('sha256', $url);
        if (array_key_exists($cacheKey, $this->responses)) {
            return $this->responses[$cacheKey];
        }

        $hourKey = 'pagespeed:hourly:'.now()->format('YmdH');
        $limit = max(0, (int) config('webpulse.pagespeed.max_requests_per_hour', 60));
        Cache::add($hourKey, 0, now()->endOfHour());

        if ($limit === 0 || Cache::increment($hourKey) > $limit) {
            return $this->responses[$cacheKey] = 'The hourly PageSpeed request limit has been reached.';
        }

        $query = http_build_query([
            'url' => $url,
            'strategy' => 'mobile',
            'key' => $apiKey,
        ], '', '&', PHP_QUERY_RFC3986);
        $categories = (array) config('webpulse.pagespeed.categories', ['PERFORMANCE', 'ACCESSIBILITY']);
        foreach ($categories as $psiCategory) {
            $query .= '&category='.rawurlencode((string) $psiCategory);
        }
        $endpoint = (string) config('webpulse.pagespeed.endpoint');
        $requestUrl = $endpoint.(str_contains($endpoint, '?') ? '&' : '?').$query;

        try {
            $response = Http::timeout((int) config('webpulse.pagespeed.timeout_seconds', 60))
                ->get($requestUrl);
            if ($response->serverError()) {
                $response = Http::timeout((int) config('webpulse.pagespeed.timeout_seconds', 60))
                    ->get($requestUrl);
            }
        } catch (\Throwable $exception) {
            logger()->warning('PageSpeed Insights request failed.', [
                'exception' => $exception::class,
            ]);

            return $this->responses[$cacheKey] = 'Google PageSpeed Insights could not be reached.';
        }

        if (! $response->successful()) {
            return $this->responses[$cacheKey] = $this->failureReason($response);
        }

        $payload = $response->json();
        if (! is_array($payload)) {
            return $this->responses[$cacheKey] = 'Google PageSpeed Insights returned an invalid response.';
        }

        return $this->responses[$cacheKey] = $payload;
    }

    private function failureReason(Response $response): string
    {
        return match ($response->status()) {
            429 => 'Google PageSpeed Insights rate limit was reached.',
            403 => 'Google PageSpeed Insights rejected the configured API key.',
            default => 'Google PageSpeed Insights returned HTTP '.$response->status().'.',
        };
    }

    /**
     * @param  array<string, mixed>|mixed  $audits
     * @return array<string, string>
     */
    private function performanceMetrics(mixed $audits): array
    {
        if (! is_array($audits)) {
            return [];
        }

        $metricNames = [
            'first-contentful-paint' => 'First contentful paint',
            'largest-contentful-paint' => 'Largest contentful paint',
            'speed-index' => 'Speed index',
            'interactive' => 'Time to interactive',
            'total-blocking-time' => 'Total blocking time',
            'cumulative-layout-shift' => 'Cumulative layout shift',
        ];
        $metrics = [];

        foreach ($metricNames as $auditId => $label) {
            $displayValue = $audits[$auditId]['displayValue'] ?? null;
            if (is_string($displayValue) && trim($displayValue) !== '') {
                $metrics[$label] = mb_substr(trim(strip_tags($displayValue)), 0, 100);
            }
        }

        return $metrics;
    }
}
