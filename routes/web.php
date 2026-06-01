<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('register');
});

// 認証が必要なルート
Route::middleware('auth')->group(function () {
    Route::get('/contacts', [ContactController::class, 'index']);
    Route::post('/contacts/confirm', [ContactController::class, 'confirm']);
    Route::post('/contacts', [ContactController::class, 'store']);
});

