<?php

declare(strict_types=1);

use App\Http\Controllers\Internal\NoticeController;
use Illuminate\Support\Facades\Route;

Route::post('notice/send', [NoticeController::class, 'send']);
Route::get('notice/records', [NoticeController::class, 'records']);
