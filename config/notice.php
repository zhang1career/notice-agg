<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Internal callers (POST /internal/notice/*)
    |--------------------------------------------------------------------------
    | Same header as legacy mall_agg: X-Internal-Token
    */
    'internal' => [
        'participant_token' => (string) env(
            'NOTICE_INTERNAL_PARTICIPANT_TOKEN',
            env('MALL_INTERNAL_PARTICIPANT_TOKEN', '')
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Keepcon (service_foundation app_keepcon) HTTP dispatch
    |--------------------------------------------------------------------------
    | POST {API_GATEWAY_BASE_URL}/api/keepcon/internal/messages
    */
    'keepcon' => [
        'base_url' => rtrim((string) env('API_GATEWAY_BASE_URL', ''), '/'),
        'access_key' => (string) env('KEEPCON_ACCESS_KEY', ''),
        'timeout_seconds' => (int) env('KEEPCON_TIMEOUT_SECONDS', 10),
    ],

    'api' => [
        'log_http_errors' => filter_var(env('NOTICE_API_LOG_HTTP_ERRORS', true), FILTER_VALIDATE_BOOL),
        'normalize_5xx_json_body' => filter_var(env('NOTICE_API_NORMALIZE_5XX', false), FILTER_VALIDATE_BOOL),
        'normalize_5xx_message' => (string) env('NOTICE_API_NORMALIZE_5XX_MESSAGE', '服务器内部错误'),
    ],
];
