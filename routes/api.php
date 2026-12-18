<?php

use App\Http\Controllers\Api\EventApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    Route::get('/events', [EventApiController::class, 'index']);
    Route::get('/events/{id}', [EventApiController::class, 'show']);
    Route::get('/events/{id}/cek-kuota', [EventApiController::class, 'cekKuota']);
    Route::post('/events', [EventApiController::class, 'store']);
    Route::put('/events/{id}', [EventApiController::class, 'update']);
    Route::delete('/events/{id}', [EventApiController::class, 'destroy']);
});