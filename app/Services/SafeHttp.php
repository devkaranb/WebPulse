<?php

namespace App\Services;

use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class SafeHttp
{
    public function __construct(private readonly UrlGuard $guard) {}

    public function get(string $url): SafeResponse
    {
        return $this->request('GET', $url);
    }

    public function head(string $url): SafeResponse
    {
        return $this->request('HEAD', $url);
    }

    public function request(string $method, string $url): SafeResponse
    {
        $method = strtoupper($method);
        if (! in_array($method, ['GET', 'HEAD'], true)) {
            throw new \InvalidArgumentException('SafeHttp only supports GET and HEAD requests.');
        }

        $maxRedirects = (int) config('webpulse.scan.max_redirects', 5);
        $maxBytes = (int) config('webpulse.scan.max_response_bytes', 2_000_000);
        $redirects = [];

        for ($redirect = 0; $redirect <= $maxRedirects; $redirect++) {
            $safeUrl = $this->guard->inspect($url);
            $response = $this->sendPinnedRequest($method, $safeUrl, $maxBytes);

            if (! in_array($response->status(), [301, 302, 303, 307, 308], true)) {
                $length = $response->header('Content-Length');
                if ($length !== null && ctype_digit($length) && (int) $length > $maxBytes) {
                    throw ValidationException::withMessages([
                        'url' => 'The website response is larger than the scan limit.',
                    ]);
                }

                $body = $this->readBody($response, $maxBytes);

                return new SafeResponse($response->status(), $response->headers(), $body, $safeUrl->url, $redirects);
            }

            $location = $response->header('Location');
            if (! is_string($location) || $location === '') {
                return new SafeResponse($response->status(), $response->headers(), '', $safeUrl->url, $redirects);
            }

            if ($redirect === $maxRedirects) {
                throw ValidationException::withMessages([
                    'url' => 'The website redirected too many times.',
                ]);
            }

            $redirectUrl = (string) UriResolver::resolve(
                new Uri($safeUrl->url),
                new Uri($location),
            );
            $redirects[] = [
                'status' => $response->status(),
                'from' => $safeUrl->url,
                'to' => $redirectUrl,
            ];
            $url = $redirectUrl;
            $method = $response->status() === 303 ? 'GET' : $method;
        }

        throw new \LogicException('Redirect processing exited unexpectedly.');
    }

    private function sendPinnedRequest(string $method, SafeUrl $url, int $maxBytes): Response
    {
        if (! defined('CURLOPT_RESOLVE')) {
            throw new \RuntimeException('The cURL extension with DNS pinning support is required for safe scans.');
        }

        $address = $url->addresses[0];
        $resolveAddress = str_contains($address, ':') ? '['.$address.']' : $address;
        $resolve = [$url->host.':'.$url->port.':'.$resolveAddress];

        return Http::withOptions([
            'allow_redirects' => false,
            'connect_timeout' => 5,
            'timeout' => (int) config('webpulse.scan.timeout_seconds', 12),
            'verify' => true,
            'progress' => static function (int $downloadTotal, int $downloaded) use ($maxBytes): bool {
                if ($downloaded > $maxBytes) {
                    throw new \LengthException('Website response exceeds the scan size limit.');
                }

                return false;
            },
            'curl' => [
                CURLOPT_RESOLVE => $resolve,
            ],
        ])->withHeaders([
            'User-Agent' => config('webpulse.scan.user_agent'),
            'Accept' => 'text/html,application/xhtml+xml;q=0.9,*/*;q=0.1',
            'Connection' => 'close',
        ])->send($method, $url->url);
    }

    private function readBody(Response $response, int $maxBytes): string
    {
        $body = $response->toPsrResponse()->getBody();
        $contents = $body->read($maxBytes + 1);
        if (strlen($contents) > $maxBytes) {
            throw ValidationException::withMessages([
                'url' => 'The website response is larger than the scan limit.',
            ]);
        }

        return $contents;
    }
}
