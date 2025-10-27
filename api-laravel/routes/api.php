<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public test endpoint
Route::get('/hello', function () {
    return response()->json([
        'message' => 'Hello from Laravel API!',
        'timestamp' => now()->toDateTimeString(),
    ]);
});

// Protected endpoint (requires authentication)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
