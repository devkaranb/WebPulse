<?php

namespace App\Services;

use App\Ai\Agents\ScanAdvisor;
use JsonException;
use RuntimeException;

class AiAdvisor
{
    /**
     * @param iterable<array<string, mixed>|object> $findings
     * @return array{summary: string, recommendations: list<array<string, string>>}
     */
    public function generate(iterable $findings): array
    {
        $rows = collect($findings)
            ->filter(fn ($finding): bool => in_array(data_get($finding, 'status'), ['fail', 'warn'], true))
            ->take(40)
            ->map(fn ($finding): array => [
                'finding_key' => (string) data_get($finding, 'check_key', data_get($finding, 'key', '')),
                'category' => (string) data_get($finding, 'category', ''),
                'severity' => (string) data_get($finding, 'severity', ''),
                'title' => mb_substr((string) data_get($finding, 'title', ''), 0, 200),
                'detail' => mb_substr((string) data_get($finding, 'detail', ''), 0, 500),
            ])
            ->filter(fn (array $finding): bool => $finding['finding_key'] !== '')
            ->values();

        $knownKeys = $rows->pluck('finding_key')->unique()->all();
        $prompt = json_encode(['findings' => $rows->all()], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        $response = ScanAdvisor::make()->prompt(
            'Create the requested JSON summary and recommendations for these structured findings: '.$prompt,
            provider: (string) config('webpulse.ai.provider', 'gemini'),
            model: (string) config('webpulse.ai.model', 'gemini-2.5-flash'),
            timeout: 45,
        );

        try {
            $output = json_decode($response->text, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new RuntimeException('The AI response was not valid JSON.', previous: $exception);
        }

        if (! is_array($output) || ! is_string($output['summary'] ?? null) || trim($output['summary']) === '') {
            throw new RuntimeException('The AI response did not contain a valid summary.');
        }

        $recommendations = [];
        foreach (array_slice(is_array($output['recommendations'] ?? null) ? $output['recommendations'] : [], 0, 20) as $item) {
            if (! is_array($item)
                || ! is_string($item['finding_key'] ?? null)
                || ! in_array($item['finding_key'], $knownKeys, true)) {
                continue;
            }

            $priority = in_array($item['priority'] ?? null, ['high', 'medium', 'low'], true)
                ? $item['priority']
                : null;
            $effort = in_array($item['effort'] ?? null, ['low', 'medium', 'high'], true)
                ? $item['effort']
                : null;

            if ($priority === null || $effort === null) {
                continue;
            }

            $recommendation = [];
            foreach (['title', 'why', 'how'] as $field) {
                if (! is_string($item[$field] ?? null) || trim($item[$field]) === '') {
                    continue 2;
                }

                $recommendation[$field] = mb_substr(trim($item[$field]), 0, 1200);
            }

            $recommendation['finding_key'] = $item['finding_key'];
            $recommendation['priority'] = $priority;
            $recommendation['effort'] = $effort;
            $recommendations[] = $recommendation;

            if (count($recommendations) === 5) {
                break;
            }
        }

        return [
            'summary' => mb_substr(trim($output['summary']), 0, 1500),
            'recommendations' => $recommendations,
        ];
    }
}
