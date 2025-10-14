<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/', function (Request $request) {
    return response()->json([
    'message' => 'LPH API',
    'success' => true,
], 200);
});

 Route::post('transactions', [ReportController::class, 'process']);


Route::post('/transactions-2', function (Request $request) {
    return response()->json([
    'message' => 'transaction',
    'success' => true,
], 200);
});
