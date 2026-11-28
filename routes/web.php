<?php

use App\Http\Controllers\StudentAuthController;
use App\Http\Controllers\StudentCatalogController;
use App\Http\Controllers\StudentProgressController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/locale', function (Request $request) {
    $current = app()->getLocale();
    $next = $request->input('locale');

    if (! is_string($next) || ! in_array($next, ['en', 'id'], true)) {
        $next = $current === 'en' ? 'id' : 'en';
    }

    $request->session()->put('locale', $next);

    return back()->withCookie(cookie('arkiva_locale', $next, 60 * 24 * 365));
})->name('locale.switch');

Route::get('/', [StudentCatalogController::class, 'magazine'])->name('home');
Route::get('/magazine/{issueSlug}', [StudentCatalogController::class, 'magazine'])->name('magazine.issue');
Route::redirect('/e-magazine', '/')->name('magazine.show');
Route::get('/jenjang/{level}', [StudentCatalogController::class, 'level'])->name('levels.show');
Route::get('/jenjang/{level}/{topic}/{lesson}', [StudentCatalogController::class, 'lesson'])
    ->scopeBindings()
    ->name('lessons.show');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [StudentAuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [StudentAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

    Route::get('/daftar', [StudentAuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [StudentAuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::get('/progres', [StudentProgressController::class, 'index'])->name('progress.index');
    Route::post('/keluar', [StudentAuthController::class, 'logout'])->name('logout');
});
