<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibraryController;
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
    return view('auth.login');
});

// ログイン認証がされている状態の時のみ
Route::middleware('auth')->group(function () {
    // 一覧ページ
    Route::get("/library/index", [LibraryController::class, "index"]);
    // 貸出フォーム
    Route::get("/library/borrow/{id}", [LibraryController::class, "borrowingForm"]);
    // 貸出処理
    Route::post("/library/borrow", [LibraryController::class, "borrow"]);
    // 返却処理
    Route::post("/library/return", [LibraryController::class, "returnBook"]);
    // 貸出履歴ページ
    Route::get("/library/history", [LibraryController::class, "history"]);
    Route::get("/library/{id}", [LibraryController::class, "show"]);
    // レビュー投稿
    Route::post("/library/{id}/review", [LibraryController::class, "storeReview"]);
});

require __DIR__.'/auth.php';
