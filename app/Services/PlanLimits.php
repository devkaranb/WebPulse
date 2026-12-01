<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use App\Jobs\RunScan;
use App\Models\Scan;
use App\Models\User;
use App\Models\Website;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PlanLimits
{
    public function siteLimit(): int
    {
        return (int) config('webpulse.limits.sites', 3);
    }

    public function dailyScanLimit(): int
    {
        return (int) config('webpulse.limits.scans_per_day', 10);
    }

    public function sitesRemaining(User $user): int
    {
        return max(0, $this->siteLimit() - $user->websites()->count());
    }

    public function scansToday(User $user): int
    {
        return $user->scans()->where('created_at', '>=', now()->startOfDay())->count();
    }

    public function scansRemaining(User $user): int
    {
        return max(0, $this->dailyScanLimit() - $this->scansToday($user));
    }

    public function canAddWebsite(User $user): bool
    {
        return $this->sitesRemaining($user) > 0;
    }

    public function assertCanAddWebsite(User $user): void
    {
        if (! $this->canAddWebsite($user)) {
            throw ValidationException::withMessages([
                'url' => 'You have reached the website limit on the free plan.',
            ]);
        }
    }

    public function scanBlockReason(User $user, Website $website): ?string
    {
        if ($user->websites()->whereKey($website->getKey())->doesntExist()) {
            return 'This website is not available in your account.';
        }

        if ($user->scans()->whereIn('status', ['queued', 'running'])->exists()) {
            return 'You already have a scan in progress.';
        }

        if ($this->scansToday($user) >= $this->dailyScanLimit()) {
            return 'You have reached your daily scan limit.';
        }

        $cooldown = (int) config('webpulse.limits.site_cooldown_seconds', 60);
        $lastScanAt = $website->scans()->latest('created_at')->value('created_at');
        $lastScanAt = $lastScanAt ? CarbonImmutable::parse($lastScanAt) : null;
        if ($lastScanAt && $lastScanAt->gt(now()->subSeconds($cooldown))) {
            $remaining = $cooldown - (int) now()->diffInSeconds($lastScanAt);

            return 'This website can be scanned again in '.max(1, $remaining).' seconds.';
        }

        return null;
    }

    public function queueScan(User $user, Website $website): Scan
    {
        return DB::transaction(function () use ($user, $website): Scan {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->getKey());
            $lockedWebsite = Website::query()
                ->where('user_id', $lockedUser->getKey())
                ->lockForUpdate()
                ->findOrFail($website->getKey());

            if ($reason = $this->scanBlockReason($lockedUser, $lockedWebsite)) {
                throw ValidationException::withMessages(['scan' => $reason]);
            }

            $scan = $lockedUser->scans()->create([
                'website_id' => $lockedWebsite->getKey(),
                'status' => 'queued',
                'current_step' => 'Waiting in queue',
                'ai_status' => config('webpulse.ai.enabled') ? 'pending' : 'disabled',
            ]);

            $lockedWebsite->forceFill([
                'last_scan_id' => $scan->getKey(),
            ])->save();

            RunScan::dispatch($scan->getKey())->afterCommit();

            return $scan;
        });
    }
}
