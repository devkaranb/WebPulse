<?php

namespace Tests\Feature;

use App\Models\Scan;
use App\Models\User;
use App\Models\Website;
use App\Services\PlanLimits;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class PlanLimitsTest extends TestCase
{
    use RefreshDatabase;

    public function test_site_and_daily_scan_limits_are_enforced(): void
    {
        config(['webpulse.limits.sites' => 1, 'webpulse.limits.scans_per_day' => 1]);
        $user = User::factory()->create();
        $website = $this->website($user);
        $limits = app(PlanLimits::class);

        $this->assertFalse($limits->canAddWebsite($user));
        $this->assertSame(0, $limits->sitesRemaining($user));

        $user->scans()->create([
            'website_id' => $website->id,
            'status' => 'failed',
            'error' => 'fixture failure',
        ]);

        $this->assertSame(1, $limits->scansToday($user));
        $this->assertSame('You have reached your daily scan limit.', $limits->scanBlockReason($user, $website));
    }

    public function test_only_one_scan_can_be_queued_per_user_and_website_cooldown_applies(): void
    {
        Queue::fake();
        $user = User::factory()->create();
        $first = $this->website($user, 'one.example');
        $second = $this->website($user, 'two.example');
        $limits = app(PlanLimits::class);

        $scan = $limits->queueScan($user, $first);
        $this->assertSame('queued', $scan->status);
        $this->assertSame($scan->id, $first->fresh()->last_scan_id);
        $this->assertSame('You already have a scan in progress.', $limits->scanBlockReason($user, $second));

        $scan->update(['status' => 'completed', 'finished_at' => now()]);
        $this->assertStringContainsString('seconds', (string) $limits->scanBlockReason($user, $first));
    }

    private function website(User $user, string $host = 'example.com'): Website
    {
        return $user->websites()->create([
            'name' => $host,
            'url' => 'https://'.$host.'/',
            'url_hash' => hash('sha256', $host),
            'host' => $host,
        ]);
    }
}
