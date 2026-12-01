<?php

$siteLimit = (int) env('WEBPULSE_SITE_LIMIT', 3);
$dailyScanLimit = (int) env('WEBPULSE_DAILY_SCAN_LIMIT', 10);

return [
    'plans' => [
        'free' => [
            'name' => 'Free',
            'max_sites' => $siteLimit,
            'max_scans_per_day' => $dailyScanLimit,
        ],
    ],
    'categories' => [
        'performance',
        'accessibility',
        'seo',
        'security',
        'links',
        'mobile',
    ],
    'limits' => [
        'sites' => $siteLimit,
        'scans_per_day' => $dailyScanLimit,
        'active_scans' => 1,
        'site_cooldown_seconds' => 60,
        'scan_actions_per_minute' => 10,
    ],
    'scan' => [
        'timeout_seconds' => 12,
        'max_redirects' => 5,
        'max_response_bytes' => 2_000_000,
        'max_links_to_check' => 50,
        'user_agent' => 'WebPulse-HealthCheck/1.0 (+https://webpulse.local)',
        'tls_timeout_seconds' => 5,
        'certificate_expiry_warning_days' => 30,
        'categories' => [
            'performance',
            'accessibility',
            'seo',
            'security',
            'links',
            'mobile',
        ],
        'weights' => [
            'performance' => 25,
            'accessibility' => 20,
            'seo' => 20,
            'security' => 15,
            'links' => 10,
            'mobile' => 10,
        ],
        'grade_boundaries' => [
            'A' => 90,
            'B' => 75,
            'C' => 50,
        ],
    ],
    'pagespeed' => [
        'endpoint' => 'https://www.googleapis.com/pagespeedonline/v5/runPagespeed',
        'api_key' => env('GOOGLE_PAGESPEED_API_KEY'),
        'max_requests_per_hour' => (int) env('WEBPULSE_PAGESPEED_MAX_REQUESTS_PER_HOUR', 60),
        'timeout_seconds' => 60,
        'categories' => ['PERFORMANCE', 'ACCESSIBILITY'],
    ],
    'ai' => [
        'enabled' => (bool) env('WEBPULSE_AI_ENABLED', false),
        'provider' => env('AI_PROVIDER', 'gemini'),
        'model' => env('AI_MODEL', 'gemini-2.5-flash'),
        'max_retries' => 2,
    ],
];
