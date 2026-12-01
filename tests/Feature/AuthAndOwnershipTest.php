<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Laravel\Socialite\Facades\Socialite;
use Tests\TestCase;

class AuthAndOwnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('auth.google.redirect'));
    }

    public function test_google_callback_creates_a_user_and_authenticates_them(): void
    {
        $profile = new class
        {
            public array $user = ['verified_email' => true];

            public function getId(): string
            {
                return 'google-user-123';
            }

            public function getEmail(): string
            {
                return 'karan@example.com';
            }

            public function getName(): string
            {
                return 'Karan';
            }

            public function getAvatar(): string
            {
                return 'https://lh3.googleusercontent.com/avatar';
            }
        };
        $provider = new class($profile)
        {
            public function __construct(private readonly object $profile) {}

            public function user(): object
            {
                return $this->profile;
            }
        };
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $this->get(route('auth.google.callback'))->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'google_id' => 'google-user-123',
            'email' => 'karan@example.com',
        ]);
    }

    public function test_users_cannot_view_another_users_website(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $website = $owner->websites()->create([
            'name' => 'Private site',
            'url' => 'https://example.com/',
            'url_hash' => hash('sha256', 'example.com'),
            'host' => 'example.com',
        ]);

        $this->assertFalse(Gate::forUser($otherUser)->allows('view', $website));
        $this->actingAs($otherUser)->get(route('sites.show', $website))->assertNotFound();
    }

    public function test_authenticated_product_pages_render_for_their_owner(): void
    {
        $user = User::factory()->create();
        $website = $user->websites()->create([
            'name' => 'Example',
            'url' => 'https://example.com/',
            'url_hash' => hash('sha256', 'example.com'),
            'host' => 'example.com',
        ]);
        $scan = $user->scans()->create([
            'website_id' => $website->id,
            'status' => 'completed',
            'overall_score' => 80,
            'category_scores' => [
                'performance' => ['status' => 'not_checked', 'score' => null, 'reason' => 'No API key.'],
                'accessibility' => ['status' => 'not_checked', 'score' => null, 'reason' => 'No API key.'],
                'seo' => ['status' => 'checked', 'score' => 80, 'reason' => null],
                'security' => ['status' => 'checked', 'score' => 80, 'reason' => null],
                'links' => ['status' => 'checked', 'score' => 100, 'reason' => null],
                'mobile' => ['status' => 'checked', 'score' => 100, 'reason' => null],
            ],
            'started_at' => now()->subMinute(),
            'finished_at' => now(),
        ]);
        $scan->findings()->create([
            'category' => 'seo',
            'check_key' => 'seo.title',
            'status' => 'fail',
            'title' => 'Page title is missing',
            'detail' => 'Add a descriptive title.',
            'weight' => 3,
        ]);
        $website->update(['last_scan_id' => $scan->id, 'last_score' => 80]);

        $this->actingAs($user);
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Manage websites')
            ->assertSee('Website history')
            ->assertSee('Open latest scan report')
            ->assertSee(route('scans.show', $scan));
        $this->get(route('websites.index'))
            ->assertOk()
            ->assertSee('Your websites')
            ->assertSee(route('sites.show', $website))
            ->assertSee(route('scans.show', $scan));
        $this->get(route('sites.show', $website))->assertOk();
        $this->get(route('sites.show', $website))
            ->assertSee('Scan history')
            ->assertSee(route('scans.show', $scan));
        $this->get(route('scans.show', $scan))
            ->assertOk()
            ->assertSee('All findings');
        $this->get(route('settings'))->assertOk();
    }

    public function test_websites_page_is_protected_from_guests(): void
    {
        $this->get(route('websites.index'))->assertRedirect(route('auth.google.redirect'));
    }
}
