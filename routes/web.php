<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::get('/', static fn () => response()->json([
    'service' => 'notice-agg',
    'hint' => 'Internal notice APIs: POST /internal/notice/send (requires X-Internal-Token).',
]));
