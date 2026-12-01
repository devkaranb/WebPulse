<?php

namespace Tests\Unit;

use App\Services\SafeHttp;
use App\Services\UrlGuard;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class UrlGuardTest extends TestCase
{
    public function test_it_normalizes_public_urls_and_rejects_unsafe_targets(): void
    {
        $guard = $this->publicDnsGuard();

        $this->assertSame('https://example.com/', $guard->normalize(' Example.com '));

        foreach ([
            'http://localhost',
            'http://127.0.0.1',
            'http://169.254.169.254',
            'http://[::1]',
            'file:///etc/passwd',
            'https://user:pass@example.com',
            'https://example.com:8080',
        ] as $url) {
            try {
                $guard->inspect($url);
                $this->fail("Expected {$url} to be rejected.");
            } catch (ValidationException) {
                $this->assertTrue(true);
            }
        }
    }

    public function test_it_rejects_a_public_hostname_that_resolves_to_a_private_address(): void
    {
        $guard = new class extends UrlGuard
        {
            protected function resolve(string $host): array
            {
                return ['10.0.0.8'];
            }
        };

        $this->expectException(ValidationException::class);
        $guard->inspect('https://example.com');
    }

    public function test_it_revalidates_redirects_before_making_the_next_request(): void
    {
        Http::fake([
            'https://example.com/*' => Http::response('', 302, ['Location' => 'http://127.0.0.1/admin']),
        ]);

        $this->expectException(ValidationException::class);
        (new SafeHttp($this->publicDnsGuard()))->get('https://example.com/');
    }

    public function test_it_records_the_validated_redirect_chain(): void
    {
        Http::fakeSequence()
            ->push('', 301, ['Location' => '/new-home'])
            ->push('<html>ok</html>', 200, ['Content-Type' => 'text/html']);

        $response = (new SafeHttp($this->publicDnsGuard()))->get('https://example.com/');

        $this->assertSame('https://example.com/new-home', $response->url);
        $this->assertSame([
            ['status' => 301, 'from' => 'https://example.com/', 'to' => 'https://example.com/new-home'],
        ], $response->redirects);
        Http::assertSentCount(2);
    }

    public function test_it_fetches_a_validated_url_with_the_scan_user_agent(): void
    {
        config(['webpulse.scan.user_agent' => 'WebPulse-Test/1.0']);
        Http::fake([
            'https://example.com/*' => Http::response('<html>ok</html>', 200, ['Content-Type' => 'text/html']),
        ]);

        $response = (new SafeHttp($this->publicDnsGuard()))->get('https://example.com/');

        $this->assertSame(200, $response->status);
        $this->assertSame('<html>ok</html>', $response->body);
        Http::assertSent(fn ($request): bool => $request->hasHeader('User-Agent', 'WebPulse-Test/1.0'));
    }

    private function publicDnsGuard(): UrlGuard
    {
        return new class extends UrlGuard
        {
            protected function resolve(string $host): array
            {
                return ['93.184.216.34'];
            }
        };
    }
}
