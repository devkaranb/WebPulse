<?php

namespace Tests\Feature;

use App\Ai\Agents\ScanAdvisor;
use App\Models\Finding;
use App\Services\AiAdvisor;
use Tests\TestCase;

class AiAdvisorTest extends TestCase
{
    public function test_it_drops_recommendations_for_unknown_findings(): void
    {
        config([
            'webpulse.ai.provider' => 'gemini',
            'webpulse.ai.model' => 'gemini-2.5-flash',
        ]);
        ScanAdvisor::fake([
            json_encode([
                'summary' => 'The homepage needs a clearer title.',
                'recommendations' => [
                    [
                        'finding_key' => 'seo.title',
                        'priority' => 'high',
                        'effort' => 'low',
                        'title' => 'Add a page title',
                        'why' => 'Search results need a descriptive title.',
                        'how' => 'Add a concise title element.',
                    ],
                    [
                        'finding_key' => 'unknown.finding',
                        'priority' => 'high',
                        'effort' => 'low',
                        'title' => 'Unverified advice',
                        'why' => 'This key was not reported.',
                        'how' => 'Do not apply this recommendation.',
                    ],
                ],
            ], JSON_THROW_ON_ERROR),
        ])->preventStrayPrompts();

        $finding = new Finding([
            'category' => 'seo',
            'check_key' => 'seo.title',
            'severity' => 'high',
            'status' => 'fail',
            'title' => 'Page title is missing',
            'detail' => 'Add a descriptive title element.',
        ]);

        $result = app(AiAdvisor::class)->generate([$finding]);

        $this->assertSame('The homepage needs a clearer title.', $result['summary']);
        $this->assertCount(1, $result['recommendations']);
        $this->assertSame('seo.title', $result['recommendations'][0]['finding_key']);
        ScanAdvisor::assertPrompted(fn ($prompt): bool => str_contains($prompt->prompt, 'seo.title'));
    }
}
