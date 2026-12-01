<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Website;
use App\Services\PlanLimits;
use App\Services\ScanActionThrottle;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class WebsiteDetail extends Component
{
    use WithPagination;

    #[Locked]
    public int $websiteId;

    public bool $confirmingDelete = false;

    public ?string $actionError = null;

    public function mount(int $website): void
    {
        $website = $this->user()->websites()->findOrFail($website);
        Gate::authorize('view', $website);
        $this->websiteId = $website->getKey();
    }

    public function scanNow(PlanLimits $limits, ScanActionThrottle $throttle)
    {
        if (! $throttle->allow('queue')) {
            $this->actionError = 'Too many scan requests. Please wait a minute and try again.';

            return null;
        }

        $website = $this->website();
        Gate::authorize('view', $website);

        try {
            $scan = $limits->queueScan($this->user(), $website);
        } catch (ValidationException $exception) {
            $this->actionError = $exception->validator->errors()->first();

            return null;
        }

        return $this->redirectRoute('scans.show', ['scan' => $scan->getKey()]);
    }

    public function requestDelete(): void
    {
        Gate::authorize('delete', $this->website());
        $this->confirmingDelete = true;
    }

    public function cancelDelete(): void
    {
        $this->confirmingDelete = false;
    }

    public function deleteWebsite()
    {
        $website = $this->website();
        Gate::authorize('delete', $website);
        $website->delete();

        session()->flash('status', 'Website and its scan history were deleted.');

        return $this->redirectRoute('dashboard');
    }

    public function render()
    {
        $website = $this->website();
        Gate::authorize('view', $website);

        $scans = $website->scans()->with('findings')->latest()->paginate(20);
        $history = $website->scans()->where('status', 'completed')->whereNotNull('overall_score')
            ->latest()->limit(20)->get()->reverse()->values();
        $latest = $history->last();
        $previous = $history->count() > 1 ? $history[$history->count() - 2] : null;
        $categoryTrends = collect(config('webpulse.categories', []))->mapWithKeys(function (string $category) use ($latest, $previous): array {
            $score = data_get($latest?->category_scores, $category.'.score');
            $previousScore = data_get($previous?->category_scores, $category.'.score');

            return [$category => [
                'score' => $score,
                'previous' => $previousScore,
            ]];
        });
        $activeScan = $website->scans()->whereIn('status', ['queued', 'running'])->latest()->first();
        $limits = app(PlanLimits::class);
        $scanReason = $limits->scanBlockReason($this->user(), $website);

        return view('livewire.website-detail', [
            'website' => $website,
            'scans' => $scans,
            'history' => $history,
            'latest' => $latest,
            'activeScan' => $activeScan,
            'categoryTrends' => $categoryTrends,
            'chartValues' => $history->pluck('score')->values()->all(),
            'canScan' => $scanReason === null,
            'scanReason' => $scanReason,
            'scansTodayRemaining' => $limits->scansRemaining($this->user()),
            'maxScansToday' => $limits->dailyScanLimit(),
        ])->layout('layouts.app', ['title' => $website->name]);
    }

    private function website(): Website
    {
        return $this->user()->websites()->findOrFail($this->websiteId);
    }

    private function user(): User
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 401);

        return $user;
    }
}
