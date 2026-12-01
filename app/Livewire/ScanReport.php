<?php

namespace App\Livewire;

use App\Jobs\GenerateScanSummary;
use App\Models\Finding;
use App\Models\Scan;
use App\Models\User;
use App\Services\PlanLimits;
use App\Services\ScanActionThrottle;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ScanReport extends Component
{
    #[Locked]
    public int $scanId;

    public string $statusFilter = 'all';

    public ?string $actionMessage = null;

    public function mount(int $scan): void
    {
        $scan = $this->user()->scans()->findOrFail($scan);
        Gate::authorize('view', $scan);
        $this->scanId = $scan->getKey();
    }

    public function setStatusFilter(string $filter): void
    {
        if (! in_array($filter, ['all', 'fail', 'warn', 'pass', 'info', 'not_checked'], true)) {
            abort(422, 'Invalid finding filter.');
        }

        $this->statusFilter = $filter;
    }

    public function scanAgain(PlanLimits $limits, ScanActionThrottle $throttle)
    {
        if (! $throttle->allow('queue')) {
            $this->actionMessage = 'Too many scan requests. Please wait a minute and try again.';

            return null;
        }

        $scan = $this->scan();
        Gate::authorize('view', $scan);
        $website = $this->user()->websites()->findOrFail($scan->website_id);
        try {
            $newScan = $limits->queueScan($this->user(), $website);
        } catch (ValidationException $exception) {
            $this->actionMessage = $exception->validator->errors()->first();

            return null;
        }

        return $this->redirectRoute('scans.show', ['scan' => $newScan->getKey()]);
    }

    public function retryAi(ScanActionThrottle $throttle): void
    {
        if (! config('webpulse.ai.enabled')) {
            $this->actionMessage = 'AI summaries are currently disabled. Your scan report is complete.';

            return;
        }

        if (! $throttle->allow('ai')) {
            $this->actionMessage = 'Too many AI retry requests. Please wait a minute and try again.';

            return;
        }

        $scan = $this->scan();
        Gate::authorize('view', $scan);
        $maxRetries = (int) config('webpulse.ai.max_retries', 2);
        if ($scan->ai_retry_count >= $maxRetries) {
            $this->actionMessage = 'The AI retry limit has been reached for this scan.';

            return;
        }

        $scan->forceFill([
            'ai_status' => 'pending',
            'ai_retry_count' => $scan->ai_retry_count + 1,
        ])->save();

        try {
            GenerateScanSummary::dispatch($scan->getKey());
            $this->actionMessage = 'AI analysis retry queued.';
        } catch (\Throwable $exception) {
            logger()->warning('Scan AI retry could not be queued.', [
                'scan_id' => $scan->getKey(),
                'exception' => $exception::class,
            ]);
            $scan->forceFill(['ai_status' => 'failed'])->save();
            $this->actionMessage = 'AI analysis is temporarily unavailable. Your scan findings are still ready.';
        }
    }

    public function render()
    {
        $scan = $this->scan();
        Gate::authorize('view', $scan);
        $scan->loadMissing(['website', 'findings']);

        $allFindings = $scan->findings->values();
        $categories = [];
        foreach (config('webpulse.categories', []) as $category) {
            $entry = $scan->category_scores[$category] ?? ['status' => 'not_checked', 'score' => null, 'reason' => 'This category was not checked.'];
            $categoryFindings = $allFindings->where('category', $category)->values();

            if (($entry['status'] ?? null) === 'not_checked'
                && $categoryFindings->where('status', 'not_checked')->isEmpty()) {
                $categoryFindings->push(new Finding([
                    'category' => $category,
                    'check_key' => $category.'.not_checked',
                    'severity' => 'info',
                    'status' => 'not_checked',
                    'title' => 'Not checked',
                    'detail' => $entry['reason'] ?? 'This category was not checked.',
                ]));
            }

            $categories[$category] = [
                'score' => $entry['score'] ?? null,
                'status' => $entry['status'] ?? 'not_checked',
                'reason' => $entry['reason'] ?? null,
                'metadata' => is_array($entry['metadata'] ?? null) ? $entry['metadata'] : [],
                'findings' => $categoryFindings,
            ];
        }

        $findings = $allFindings;
        foreach ($categories as $data) {
            foreach ($data['findings'] as $finding) {
                if (! $finding->exists) {
                    $findings->push($finding);
                }
            }
        }

        $filteredFindings = $this->statusFilter === 'all'
            ? $findings
            : $findings->where('status', $this->statusFilter)->values();
        $availableStatuses = ['all' => $findings->count()];
        foreach (['fail', 'warn', 'pass', 'info', 'not_checked'] as $status) {
            $availableStatuses[$status] = $findings->where('status', $status)->count();
        }
        $groupedFindings = $filteredFindings->groupBy('category');
        $limits = app(PlanLimits::class);
        $website = $this->user()->websites()->findOrFail($scan->website_id);
        $scanAgainReason = $limits->scanBlockReason($this->user(), $website);

        return view('livewire.scan-report', [
            'scan' => $scan,
            'isPolling' => in_array($scan->status, ['queued', 'running'], true)
                || in_array($scan->ai_status, ['pending', 'running'], true),
            'isPartial' => collect($scan->category_scores ?? [])->where('status', 'checked')->count() < count(config('webpulse.categories', [])),
            'categories' => $categories,
            'groupedFindings' => $groupedFindings,
            'availableStatuses' => $availableStatuses,
            'canScanAgain' => $scanAgainReason === null,
            'scanAgainReason' => $scanAgainReason,
            'durationSeconds' => $scan->started_at && $scan->completed_at
                ? (int) $scan->started_at->diffInSeconds($scan->completed_at)
                : null,
        ])->layout('layouts.app', ['title' => 'Scan report']);
    }

    private function scan(): Scan
    {
        return $this->user()->scans()->findOrFail($this->scanId);
    }

    private function user(): User
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 401);

        return $user;
    }
}
