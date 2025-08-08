<?php
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::post('/orders', [OrderController::class, 'create']);
Route::get('/csrf-token', function () {
    return response()->json(['csrf_token' => csrf_token()]);
});