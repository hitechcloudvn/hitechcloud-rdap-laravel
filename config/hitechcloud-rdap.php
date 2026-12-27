<?php

// HiTechCloud RDAP: configuration of hitechcloud/rdap-laravel.
// Publish with: php artisan vendor:publish --tag=hitechcloud-rdap-config

return [
    // API base URL; empty uses the SDK default (https://rdap.hitechcloud.vn).
    'base_url' => env('HITECHCLOUD_RDAP_URL'),

    // Request timeout (seconds) and retry policy.
    'timeout' => (float) env('HITECHCLOUD_RDAP_TIMEOUT', 30),
    'max_retries' => (int) env('HITECHCLOUD_RDAP_MAX_RETRIES', 3),
    'max_retry_delay' => (float) env('HITECHCLOUD_RDAP_MAX_RETRY_DELAY', 30),

    // Extra headers sent with every request.
    'headers' => [],
];
