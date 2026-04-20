<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\DocumentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/upload', [DocumentController::class, 'upload']);
Route::post('/chat', [ChatController::class, 'ask']);
Route::post('/chat/stream', [ChatController::class, 'stream']);
