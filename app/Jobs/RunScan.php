<?php

namespace App\Jobs;

use App\Models\Scan;
use App\Services\ScanRunner;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RunScan implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 180;

    public function __construct(public readonly int $scanId) {}

    public function handle(ScanRunner $runner): void
    {
        $scan = Scan::with(['website', 'findings'])->findOrFail($this->scanId);
        $runner->run($scan);
    }

    public function failed(?\Throwable $exception): void
    {
        $scan = Scan::find($this->scanId);
        if (! $scan) {
            return;
        }

        if ($exception) {
            report($exception);
        }

        $scan->forceFill([
            'status' => 'failed',
            'current_step' => 'Scan failed',
            'error' => $exception?->getMessage() ?: 'The scan could not be completed.',
            'finished_at' => now(),
        ])->save();
    }
}
