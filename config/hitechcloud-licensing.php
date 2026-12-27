<?php

// HiTechCloud Licensing (ELMS): configuration of hitechcloud/licensing-laravel.
// Publish with: php artisan vendor:publish --tag=hitechcloud-licensing-config

return [
    // API base URL; empty uses the SDK default (https://licensing.hitechcloud.vn/api).
    'base_url' => env('HITECHCLOUD_LICENSING_URL'),

    // API key.
    'key' => env('HITECHCLOUD_LICENSING_KEY'),

    // API secret used to sign requests (HMAC-SHA256).
    'secret' => env('HITECHCLOUD_LICENSING_SECRET'),

    // Request timeout (seconds) and retry policy.
    'timeout' => (float) env('HITECHCLOUD_LICENSING_TIMEOUT', 30),
    'max_retries' => (int) env('HITECHCLOUD_LICENSING_MAX_RETRIES', 3),
    'max_retry_delay' => (float) env('HITECHCLOUD_LICENSING_MAX_RETRY_DELAY', 30),

    // Extra headers sent with every request.
    'headers' => [],
];
