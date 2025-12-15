<?php

use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeightLogController;
use App\Http\Controllers\WeightTargetController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\WeightController;

// 会員登録画面
Route::get('/register', [RegisterController::class, 'showRegisterForm'])
    ->name('register.form');

// 会員登録処理
Route::post('/register', [RegisterController::class, 'register'])
    ->name('register');

// ログイン画面（追加）
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// ホーム画面（一時的に会員登録画面を表示）
Route::get('/', function () {
    return redirect()->route('register.form');
});

// ログアウト（Fortify）
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');


Route::middleware(['auth'])->group(function () {
// 体重登録画面（ログイン必須）
    Route::get('/weight/register', [WeightController::class, 'showRegisterForm'])
        ->name('weight.register.form');

    Route::post('/weight/register', [WeightController::class, 'register'])
        ->name('weight.register');


    // 体重管理画面
    Route::get('/weight_logs', [WeightLogController::class, 'index'])->name('weight_logs.index');
    Route::get('/weight_logs/search', [WeightLogController::class, 'search'])->name('weight_logs.search');
    Route::resource('weight_logs', WeightLogController::class)->except(['index']);

    // 目標体重設定
    Route::get('/weight_target/edit', [WeightTargetController::class, 'edit'])->name('weight_target.edit');
    Route::post('/weight_target/update', [WeightTargetController::class, 'update'])->name('weight_target.update');
});


