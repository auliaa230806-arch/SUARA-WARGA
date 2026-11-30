<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ComplaintController;
use App\Http\Controllers\Api\ResponseController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('categories', CategoryController::class);
Route::apiResource('complaints', ComplaintController::class);

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('/responses', [ResponseController::class, 'store']);
    Route::patch('/complaints/{id}/status', [ComplaintController::class, 'updateStatus']);
});
