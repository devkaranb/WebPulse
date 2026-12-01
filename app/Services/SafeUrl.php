<?php

namespace App\Services;

final readonly class SafeUrl
{
    /**
     * @param list<string> $addresses
     */
    public function __construct(
        public string $url,
        public string $host,
        public int $port,
        public array $addresses,
    ) {}
}
