<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Website;
use App\Services\PlanLimits;
use App\Services\ScanActionThrottle;
use App\Services\UrlGuard;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Dashboard extends Component
{
    public bool $showAddWebsiteModal = false;

    public string $urlInput = '';

    public string $nameInput = '';

    public ?string $urlPreview = null;

    public ?string $scanError = null;

    #[Locked]
    public ?int $createdWebsiteId = null;

    public function updatedUrlInput(UrlGuard $guard): void
    {
        $this->urlPreview = null;
        if (trim($this->urlInput) === '') {
            return;
        }

        try {
            $this->urlPreview = $guard->normalize($this->urlInput);
            $this->resetValidation('urlInput');
        } catch (ValidationException) {
            $this->urlPreview = null;
        }
    }

    public function openAddWebsiteModal(PlanLimits $limits): void
    {
        if (! $limits->canAddWebsite($this->user())) {
            $this->scanError = 'You have reached the website limit on the free plan.';

            return;
        }

        $this->resetValidation();
        $this->scanError = null;
        $this->showAddWebsiteModal = true;
    }

    public function closeAddWebsiteModal(): void
    {
        $this->showAddWebsiteModal = false;
    }

    public function addWebsite(UrlGuard $guard, PlanLimits $limits): void
    {
        $this->validate([
            'urlInput' => ['required', 'string', 'max:2048'],
            'nameInput' => ['nullable', 'string', 'max:80'],
        ]);

        $url = $guard->normalize($this->urlInput);
        $hash = hash('sha256', strtolower($url));
        $user = $this->user();
        $host = (string) parse_url($url, PHP_URL_HOST);
        $website = DB::transaction(function () use ($user, $limits, $hash, $host, $url): Website {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->getKey());
            $limits->assertCanAddWebsite($lockedUser);

            if ($lockedUser->websites()->where('url_hash', $hash)->exists()) {
                throw ValidationException::withMessages([
                    'urlInput' => 'This website is already in your dashboard.',
                ]);
            }

            return $lockedUser->websites()->create([
                'name' => trim($this->nameInput) !== '' ? trim($this->nameInput) : $host,
                'url' => $url,
                'url_hash' => $hash,
                'host' => $host,
            ]);
        });

        $this->createdWebsiteId = $website->getKey();
        $this->showAddWebsiteModal = false;
        $this->urlInput = '';
        $this->nameInput = '';
        $this->urlPreview = null;
        $this->resetValidation();
        session()->flash('status', 'Website added. You can start its first scan now.');
    }

    public function scanNow(int $websiteId, PlanLimits $limits, ScanActionThrottle $throttle)
    {
        if (! $throttle->allow('queue')) {
            $this->scanError = 'Too many scan requests. Please wait a minute and try again.';

            return null;
        }

        $website = $this->user()->websites()->findOrFail($websiteId);
        Gate::authorize('view', $website);

        try {
            $scan = $limits->queueScan($this->user(), $website);
        } catch (ValidationException $exception) {
            $this->scanError = $exception->validator->errors()->first();

            return null;
        }

        return $this->redirectRoute('scans.show', ['scan' => $scan->getKey()]);
    }

    public function render()
    {
        $user = $this->user();
        $limits = app(PlanLimits::class);
        $websites = $user->websites()->latest()->get();

        $cards = $websites->map(function (Website $website): array {
            $latestScan = $website->scans()->where('status', 'completed')->latest()->first();
            $latestAttempt = $website->scans()->latest()->first();
            $activeScan = $website->scans()->whereIn('status', ['queued', 'running'])->latest()->first();
            $recentScores = $website->scans()->where('status', 'completed')->whereNotNull('overall_score')
                ->latest()->limit(8)->pluck('overall_score')->reverse()->values();
            $scanReason = app(PlanLimits::class)->scanBlockReason($this->user(), $website);

            return [
                'website' => $website,
                'latest_scan' => $latestScan,
                'latest_attempt' => $latestAttempt,
                'active_scan' => $activeScan,
                'open_issues' => $latestScan?->findings()->whereIn('status', ['fail', 'warn'])->count() ?? 0,
                'scores' => $recentScores->all(),
                'can_scan' => $scanReason === null,
                'scan_reason' => $scanReason,
            ];
        });

        $createdWebsite = $this->createdWebsiteId
            ? $user->websites()->find($this->createdWebsiteId)
            : null;
        $createdWebsiteCard = null;
        if ($createdWebsite) {
            $reason = app(PlanLimits::class)->scanBlockReason($user, $createdWebsite);
            $createdWebsiteCard = [
                'website' => $createdWebsite,
                'can_scan' => $reason === null,
                'scan_reason' => $reason,
            ];
        }

        $latestScores = $cards->pluck('latest_scan.score')->filter();
        $openIssueCount = $cards->sum('open_issues');

        return view('livewire.dashboard', [
            'cards' => $cards,
            'createdWebsiteCard' => $createdWebsiteCard,
            'averageScore' => $latestScores->isEmpty() ? null : (int) round($latestScores->avg()),
            'openIssueCount' => $openIssueCount,
            'planName' => 'Free',
            'siteLimit' => $limits->siteLimit(),
            'sitesRemaining' => $limits->sitesRemaining($user),
            'scansTodayUsed' => $limits->scansToday($user),
            'scansTodayLimit' => $limits->dailyScanLimit(),
            'scansTodayRemaining' => $limits->scansRemaining($user),
        ])->layout('layouts.app', ['title' => 'Dashboard']);
    }

    private function user(): User
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 401);

        return $user;
    }
}
