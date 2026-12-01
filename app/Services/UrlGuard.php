<?php

namespace App\Services;

use Illuminate\Validation\ValidationException;

class UrlGuard
{
    public function normalize(string $input): string
    {
        $input = trim($input);
        if ($input === '' || strlen($input) > 2048 || preg_match('/[\x00-\x20\x7f]/', $input)) {
            $this->reject();
        }

        if (! preg_match('~^[a-z][a-z0-9+.-]*://~i', $input)) {
            $input = 'https://'.$input;
        }

        $parts = parse_url($input);
        if (! is_array($parts)) {
            $this->reject();
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower(rtrim((string) ($parts['host'] ?? ''), '.'));
        $port = (int) ($parts['port'] ?? ($scheme === 'https' ? 443 : 80));

        if (! in_array($scheme, ['http', 'https'], true)
            || $host === ''
            || isset($parts['user'])
            || isset($parts['pass'])
            || ! in_array($port, [80, 443], true)
            || filter_var($host, FILTER_VALIDATE_IP)
            || preg_match('/^[0-9.]+$/', $host)
            || str_contains($host, '%')
            || ! filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)
            || in_array($host, ['localhost', 'metadata.google.internal'], true)
            || preg_match('/\.(localhost|local|internal|test|invalid)$/i', $host)) {
            $this->reject();
        }

        $authority = $host;
        if (($scheme === 'https' && $port !== 443) || ($scheme === 'http' && $port !== 80)) {
            $authority .= ':'.$port;
        }

        $path = (string) ($parts['path'] ?? '/');
        $url = $scheme.'://'.$authority.($path === '' ? '/' : $path);
        if (isset($parts['query'])) {
            $url .= '?'.$parts['query'];
        }

        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            $this->reject();
        }

        return $url;
    }

    public function inspect(string $input): SafeUrl
    {
        $url = $this->normalize($input);
        $parts = parse_url($url);
        $host = (string) $parts['host'];
        $port = (int) ($parts['port'] ?? ($parts['scheme'] === 'https' ? 443 : 80));
        $addresses = $this->resolve($host);

        if ($addresses === []) {
            throw ValidationException::withMessages([
                'url' => 'The website host could not be resolved to a public address.',
            ]);
        }

        foreach ($addresses as $address) {
            if (! $this->isPublicAddress($address)) {
                $this->reject();
            }
        }

        return new SafeUrl($url, $host, $port, array_values(array_unique($addresses)));
    }

    /**
     * @return list<string>
     */
    protected function resolve(string $host): array
    {
        $records = dns_get_record($host, DNS_A | DNS_AAAA);
        if ($records === false) {
            return [];
        }

        $addresses = [];
        foreach ($records as $record) {
            $address = $record['ip'] ?? $record['ipv6'] ?? null;
            if (is_string($address)) {
                $addresses[] = $address;
            }
        }

        return $addresses;
    }

    protected function isPublicAddress(string $address): bool
    {
        if (filter_var($address, FILTER_VALIDATE_IP) === false) {
            return false;
        }

        return filter_var(
            $address,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE,
        ) !== false;
    }

    private function reject(): never
    {
        throw ValidationException::withMessages([
            'url' => 'Enter a public website URL using HTTP or HTTPS on port 80 or 443.',
        ]);
    }
}
