<?php

namespace App\Services;

use App\Jobs\GenerateScanSummary;
use App\Models\Scan;
use App\Services\Checkers\LinksChecker;
use App\Services\Checkers\MobileChecker;
use App\Services\Checkers\PageSpeedChecker;
use App\Services\Checkers\SecurityChecker;
use App\Services\Checkers\SeoChecker;
use Illuminate\Support\Facades\DB;

class ScanRunner
{
    public function __construct(
        private readonly SafeHttp $http,
        private readonly SeoChecker $seo,
        private readonly SecurityChecker $security,
        private readonly MobileChecker $mobile,
        private readonly LinksChecker $links,
        private readonly PageSpeedChecker $pageSpeed,
        private readonly ScoreCalculator $scores,
    ) {}

    public function run(Scan $scan): void
    {
        $scan->forceFill([
            'status' => 'running',
            'started_at' => now(),
            'progress' => 5,
            'current_step' => 'Fetching homepage',
        ])->save();

        $response = $this->http->get($scan->website->url);
        if ($response->status < 200 || $response->status >= 400) {
            throw new \RuntimeException('The homepage returned HTTP '.$response->status.'.');
        }

        $isHtml = str_contains(strtolower((string) $response->header('Content-Type')), 'html')
            || preg_match('/^\s*(<!doctype html|<html)/i', $response->body) === 1;
        $results = [];
        $this->progress($scan, 20, 'Checking SEO');
        $results['seo'] = $isHtml
            ? $this->runChecker('seo', fn () => $this->seo->check($response))
            : CategoryResult::notChecked('seo', 'The homepage response is not HTML.');

        $this->progress($scan, 30, 'Checking security');
        $results['security'] = $this->runChecker(
            'security',
            fn () => $this->security->check($response, $scan->website->url),
        );

        $this->progress($scan, 40, 'Checking mobile readiness');
        $results['mobile'] = $isHtml
            ? $this->runChecker('mobile', fn () => $this->mobile->check($response))
            : CategoryResult::notChecked('mobile', 'The homepage response is not HTML.');

        $this->progress($scan, 50, 'Checking homepage links');
        $results['links'] = $isHtml
            ? $this->runChecker('links', fn () => $this->links->check($response->url, $response->body))
            : CategoryResult::notChecked('links', 'The homepage response is not HTML.');

        $this->progress($scan, 65, 'Checking performance and accessibility');
        $results['performance'] = $this->runChecker(
            'performance',
            fn () => $this->pageSpeed->check($scan->website->url, 'performance'),
        );
        $results['accessibility'] = $this->runChecker(
            'accessibility',
            fn () => $this->pageSpeed->check($scan->website->url, 'accessibility'),
        );

        $score = $this->scores->calculate($results);
        $categoryScores = [];
        foreach ($results as $category => $result) {
            $categoryScores[$category] = [
                'status' => $result->status,
                'score' => $result->score,
                'reason' => $result->reason,
                'finding_count' => count($result->findings),
                'metadata' => $result->metadata,
            ];
        }

        DB::transaction(function () use ($scan, $results, $score, $categoryScores): void {
            foreach ($results as $result) {
                foreach ($result->findings as $finding) {
                    $scan->findings()->create([
                        'category' => $result->category,
                        'check_key' => $finding['key'],
                        'severity' => $finding['severity'],
                        'status' => $finding['status'] ?? match ($finding['severity']) {
                            'critical', 'high' => 'fail',
                            'medium', 'low' => 'warn',
                            default => 'info',
                        },
                        'title' => $finding['title'],
                        'detail' => $finding['detail'],
                        'evidence' => $finding['evidence'] ?? null,
                    ]);
                }
            }

            $scan->forceFill([
                'status' => 'completed',
                'progress' => 100,
                'current_step' => 'Report ready',
                'overall_score' => $score['score'],
                'category_scores' => $categoryScores,
                'ai_status' => config('webpulse.ai.enabled') ? 'pending' : 'disabled',
                'finished_at' => now(),
            ])->save();

            $scan->website()->update(['last_score' => $score['score']]);
        });

        if (config('webpulse.ai.enabled')) {
            try {
                GenerateScanSummary::dispatch($scan->getKey());
            } catch (\Throwable $exception) {
                logger()->warning('Scan AI summary could not be queued.', [
                    'scan_id' => $scan->getKey(),
                    'exception' => $exception::class,
                ]);
                $scan->forceFill(['ai_status' => 'failed'])->save();
            }
        }
    }

    private function runChecker(string $category, callable $check): CategoryResult
    {
        try {
            return $check();
        } catch (\Throwable $exception) {
            report($exception);

            return CategoryResult::notChecked($category, 'This check could not be completed.');
        }
    }

    private function progress(Scan $scan, int $progress, string $step): void
    {
        $scan->forceFill([
            'progress' => $progress,
            'current_step' => $step,
        ])->save();
    }
}
