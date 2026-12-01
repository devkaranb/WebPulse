<?php

namespace App\Services;

final readonly class SafeResponse
{
    /**
     * @param  array<string, list<string>>  $headers
     * @param  list<array{status: int, from: string, to: string}>  $redirects
     */
    public function __construct(
        public int $status,
        public array $headers,
        public string $body,
        public string $url,
        public array $redirects = [],
    ) {}

    public function header(string $name): ?string
    {
        foreach ($this->headers as $key => $values) {
            if (strcasecmp($key, $name) === 0) {
                return $values[0] ?? null;
            }
        }

        return null;
    }
}
