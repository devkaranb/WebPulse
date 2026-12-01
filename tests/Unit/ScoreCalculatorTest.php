<?php

namespace Tests\Unit;

use App\Services\CategoryResult;
use App\Services\ScoreCalculator;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class ScoreCalculatorTest extends TestCase
{
    public function test_it_uses_configured_weights_and_renormalizes_unchecked_categories(): void
    {
        Config::set('webpulse.scan.weights', [
            'seo' => 20,
            'performance' => 80,
        ]);
        Config::set('webpulse.scan.grade_boundaries', ['A' => 90, 'B' => 75, 'C' => 50]);

        $result = app(ScoreCalculator::class)->calculate([
            'seo' => CategoryResult::checked('seo', 80),
            'performance' => CategoryResult::notChecked('performance', 'No API key.'),
        ]);

        $this->assertSame(['score' => 80, 'grade' => 'B'], $result);
    }

    public function test_it_returns_null_when_no_category_was_checked(): void
    {
        $result = app(ScoreCalculator::class)->calculate([
            'seo' => CategoryResult::notChecked('seo', 'No response.'),
        ]);

        $this->assertSame(['score' => null, 'grade' => null], $result);
    }

    public function test_it_applies_grade_boundaries(): void
    {
        Config::set('webpulse.scan.weights', ['seo' => 1]);
        Config::set('webpulse.scan.grade_boundaries', ['A' => 90, 'B' => 75, 'C' => 50]);
        $calculator = app(ScoreCalculator::class);

        $this->assertSame('A', $calculator->calculate(['seo' => CategoryResult::checked('seo', 90)])['grade']);
        $this->assertSame('B', $calculator->calculate(['seo' => CategoryResult::checked('seo', 75)])['grade']);
        $this->assertSame('C', $calculator->calculate(['seo' => CategoryResult::checked('seo', 50)])['grade']);
        $this->assertSame('F', $calculator->calculate(['seo' => CategoryResult::checked('seo', 49)])['grade']);
    }
}
