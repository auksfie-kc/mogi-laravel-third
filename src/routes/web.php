<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\MyPageController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\OwnerAuthController;
use App\Http\Controllers\OwnerPasswordController;
use App\Http\Controllers\OwnerShopController;
use App\Http\Controllers\OwnerReservationController;
use App\Http\Controllers\AdminNoticeController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\ReviewController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [ShopController::class, 'index'])->name('shops.index');
Route::get('/detail/{shop}', [ShopController::class, 'detail'])->name('shops.detail');
Route::get('/search', [ShopController::class, 'search'])->name('shops.search');

// 決済後・決済不可戻り用ルート
Route::get('/checkout/success',[StripeController::class, 'success']
)->name('checkout.success');
Route::get('/checkout/cancel',[StripeController::class, 'cancel']
)->name('checkout.cancel');



Route::middleware(['auth'])->group(function () {

    // メール確認待ち画面
    Route::get('/email/verify', function () {
        return view('user.verify-email');
    })->name('verification.notice');

    // メール内のリンクをクリックした時
    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect('/'); // 認証後のリダイレクト先
    })->middleware(['signed'])->name('verification.verify');

    // 再送信ボタン
    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('resent', true);
    })->middleware(['throttle:6,1'])->name('verification.send');
});



Route::middleware(['auth' ,'verified'])->group(function () {
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/thanks', function () {
        return view('user.done');
    })->name('done');
    Route::patch('/reservations/{reservation}', [ReservationController::class, 'update'])
        ->name('reservations.update');
    Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy'])
        ->name('reservations.destroy');
    Route::get('/reservations/{reservation}', [ReservationController::class, 'detail'])
        ->name('reservations.detail');
    Route::get('/mypage', [MyPageController::class, 'index'])->name('mypage.index');
    Route::get('/mypage/arrived', [MyPageController::class, 'arrived'])->name('mypage.arrived');
    Route::post('/favorites/{shop}', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('/favorites/{shop}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
    Route::get('/checkout/{reservation}',[StripeController::class, 'checkout'])->name('checkout');
    Route::get('/checkout/success',[StripeController::class, 'success']
    )->name('checkout.success');
    Route::get('/review/{reservation}', [ReviewController::class, 'create'])->name('review.create');
    Route::post('/review/store', [ReviewController::class, 'store'])->name('reviews.store');
});



Route::prefix('admin')->name('admin.')->group(function () {

    //管理者登録
    Route::get('/register', [AdminAuthController::class, 'index'])->name('register');
    Route::post('/register', [AdminAuthController::class, 'register'])->name('register.store');

    // 管理ログイン
    Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'store'])->name('login.store');
    Route::delete('/login', [AdminAuthController::class, 'destroy'])->name('login.destroy');

});

//管理者ログイン後よりアクセス可能
Route::middleware('auth:admin')->group(function () {

    Route::get('admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/owners/create', [OwnerController::class, 'create'])->name('admin.owners.create');
    Route::post('/owners', [OwnerController::class, 'store'])->name('admin.owners.store');
    Route::get('/owners', [OwnerController::class, 'index'])->name('admin.owners.index');
    Route::get('/notice', [AdminNoticeController::class, 'index'])->name('admin.notice.index');
    Route::post('/notice/send', [AdminNoticeController::class, 'send'])->name('admin.notice.send');
});

// オーナー側_ログイン・ログアウト
Route::prefix('owner')->name('owner.')->group(function () {
    // ログイン画面
    Route::get('/login', [OwnerAuthController::class, 'create'])->name('login');

    // ログイン処理
    Route::post('/login', [OwnerAuthController::class, 'store'])->name('login.store');

    // ログアウト
    Route::delete('/logout', [OwnerAuthController::class, 'destroy'])->name('logout');

});

// オーナー側_ログイン後よりアクセス可能
Route::middleware('auth:owner')->group(function () {
    Route::get('/dashboard', [OwnerAuthController::class, 'dashboard'])->name('owner.dashboard');
    Route::get('/owner/password', [OwnerPasswordController::class, 'edit'])->name('owner.password.edit');
    Route::post('/owner/password', [OwnerPasswordController::class, 'update'])->name('owner.password.update');
    Route::get('/owner/shop/edit', [OwnerShopController::class, 'edit'])->name('owner.shop.edit');
    Route::post('/owner/shop/update', [OwnerShopController::class, 'update'])->name('owner.shop.update');
    Route::get('/owner/reservations', [OwnerReservationController::class, 'index'])
    ->name('owner.reservations.index');
});

// オーナー側_QRコード読み取りと更新（ログイン不要）
Route::get('/owner/reservations/confirm/{reservation}',
    [OwnerReservationController::class, 'confirm'])
    ->name('owner.reservations.confirm');
Route::patch('/owner/reservations/arrived/{reservation}',
    [OwnerReservationController::class, 'arrived'])
    ->name('owner.reservations.arrived');
