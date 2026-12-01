<?php

namespace App\Services\Checkers;

use App\Services\CategoryResult;
use App\Services\HtmlDocument;
use App\Services\SafeResponse;

class MobileChecker
{
    public function check(SafeResponse $response): CategoryResult
    {
        $html = new HtmlDocument($response->body);
        $viewport = $html->meta('viewport');
        $findings = [];
        $score = 100;

        if ($viewport === null) {
            $score -= 60;
            $findings[] = $this->finding('mobile.viewport-missing', 'high', 'Responsive viewport is missing', 'Add width=device-width and an appropriate initial scale.');
        } elseif (! str_contains(strtolower($viewport), 'width=device-width')) {
            $score -= 35;
            $findings[] = $this->finding('mobile.viewport-width', 'medium', 'Viewport does not use device width', 'Set the viewport width to device-width for mobile layouts.');
        }

        if ($viewport !== null
            && (preg_match('/user-scalable\s*=\s*no/i', $viewport)
                || preg_match('/maximum-scale\s*=\s*(?:0|1(?:\.0+)?)(?:\D|$)/i', $viewport))) {
            $score -= 20;
            $findings[] = $this->finding(
                'mobile.zoom-disabled',
                'medium',
                'Pinch zoom appears to be disabled',
                'Remove user-scalable=no and restrictive maximum-scale settings so users can zoom the page.',
            );
        }

        $htmlHasText = trim((string) $html->document->textContent) !== '';
        if (! $htmlHasText) {
            $score -= 20;
            $findings[] = $this->finding('mobile.page-content', 'low', 'Homepage content could not be detected', 'Confirm the homepage renders readable content without client-only dependencies.');
        }

        return CategoryResult::checked('mobile', $score, $findings);
    }

    /**
     * @return array<string, mixed>
     */
    private function finding(string $key, string $severity, string $title, string $detail): array
    {
        return compact('key', 'severity', 'title', 'detail');
    }
}
