<?php

namespace App\Services;

class ScoreCalculator
{
    /**
     * @param array<string, CategoryResult|array{status?: string, score?: int|null}> $categories
     * @return array{score: int|null, grade: string|null}
     */
    public function calculate(array $categories): array
    {
        $weights = (array) config('webpulse.scan.weights', []);
        $weightedTotal = 0.0;
        $availableWeight = 0;

        foreach ($categories as $name => $result) {
            $score = $result instanceof CategoryResult ? $result->score : ($result['score'] ?? null);
            $status = $result instanceof CategoryResult ? $result->status : ($result['status'] ?? null);
            $weight = (int) ($weights[$name] ?? 0);

            if ($status !== 'checked' || ! is_numeric($score) || $weight <= 0) {
                continue;
            }

            $weightedTotal += max(0, min(100, (float) $score)) * $weight;
            $availableWeight += $weight;
        }

        if ($availableWeight === 0) {
            return ['score' => null, 'grade' => null];
        }

        $score = (int) round($weightedTotal / $availableWeight);

        foreach ((array) config('webpulse.scan.grade_boundaries', []) as $grade => $threshold) {
            if ($score >= (int) $threshold) {
                return ['score' => $score, 'grade' => (string) $grade];
            }
        }

        return ['score' => $score, 'grade' => 'F'];
    }
}
