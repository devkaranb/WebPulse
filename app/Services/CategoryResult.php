<?php

namespace App\Services;

final readonly class CategoryResult
{
    /**
     * @param  list<array<string, mixed>>  $findings
     * @param  array<string, mixed>  $metadata
     */
    public function __construct(
        public string $category,
        public string $status,
        public ?int $score,
        public array $findings = [],
        public ?string $reason = null,
        public array $metadata = [],
    ) {}

    /**
     * @param  list<array<string, mixed>>  $findings
     * @param  array<string, mixed>  $metadata
     */
    public static function checked(string $category, int $score, array $findings = [], array $metadata = []): self
    {
        return new self($category, 'checked', max(0, min(100, $score)), $findings, null, $metadata);
    }

    public static function notChecked(string $category, string $reason): self
    {
        return new self($category, 'not_checked', null, [], $reason);
    }
}
