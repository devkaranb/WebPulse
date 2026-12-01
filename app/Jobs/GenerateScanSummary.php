<?php

namespace App\Jobs;

use App\Models\Scan;
use App\Services\AiAdvisor;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GenerateScanSummary implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 60;

    public function __construct(public readonly int $scanId) {}

    public function handle(AiAdvisor $advisor): void
    {
        $scan = Scan::with('findings')->findOrFail($this->scanId);
        if ($scan->status !== 'completed' || ! config('webpulse.ai.enabled')) {
            return;
        }

        $scan->forceFill(['ai_status' => 'running'])->save();

        try {
            $result = $advisor->generate($scan->findings);
            $scan->forceFill([
                'ai_status' => 'done',
                'ai_summary' => $result['summary'],
                'ai_recommendations' => $result['recommendations'],
            ])->save();
        } catch (\Throwable $exception) {
            logger()->warning('Scan AI summary generation failed.', [
                'scan_id' => $scan->getKey(),
                'exception' => $exception::class,
            ]);
            $scan->forceFill([
                'ai_status' => 'failed',
                'ai_summary' => null,
                'ai_recommendations' => null,
            ])->save();
        }
    }

    public function failed(?\Throwable $exception): void
    {
        $scan = Scan::find($this->scanId);
        if (! $scan) {
            return;
        }

        if ($exception) {
            logger()->warning('Queued scan AI summary generation failed.', [
                'scan_id' => $scan->getKey(),
                'exception' => $exception::class,
            ]);
        }

        $scan->forceFill(['ai_status' => 'failed'])->save();
    }
}
