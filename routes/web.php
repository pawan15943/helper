<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

/* ---------- Admin ---------- */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('admin')->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('tools', Admin\ToolController::class)->except('show');
        Route::resource('categories', Admin\CategoryController::class)->except('show');
        Route::resource('pages', Admin\PageController::class)->except('show');

        Route::get('menus', [Admin\MenuController::class, 'index'])->name('menus.index');
        Route::post('menus', [Admin\MenuController::class, 'store'])->name('menus.store');
        Route::get('menus/{menu}/edit', [Admin\MenuController::class, 'edit'])->name('menus.edit');
        Route::put('menus/{menu}', [Admin\MenuController::class, 'update'])->name('menus.update');
        Route::delete('menus/{menu}', [Admin\MenuController::class, 'destroy'])->name('menus.destroy');

        Route::post('quick/toggle/{kind}/{id}', [Admin\QuickController::class, 'toggle'])->whereNumber('id')->name('quick.toggle');
        Route::post('quick/reorder/{kind}', [Admin\QuickController::class, 'reorder'])->name('quick.reorder');

        Route::get('feedback', [Admin\FeedbackController::class, 'index'])->name('feedback.index');
        Route::patch('feedback/{feedback}/status', [Admin\FeedbackController::class, 'status'])->name('feedback.status');
        Route::delete('feedback/{feedback}',[Admin\FeedbackController::class, 'destroy'])->name('feedback.destroy');

        Route::get('account', [Admin\AccountController::class, 'edit'])->name('account');
        Route::put('account', [Admin\AccountController::class, 'update'])->name('account.update');

        Route::middleware('superadmin')->group(function () {
            Route::get('settings', [Admin\SettingController::class, 'index'])->name('settings.index');
            Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
            Route::resource('users', Admin\UserController::class)->except('show');
        });
    });
});

/* ---------- Public ---------- */
Route::get('/visit', [SiteController::class, 'visit'])->middleware('throttle:60,1')->name('visit');
Route::post('/feedback', [SiteController::class, 'feedback'])->middleware('throttle:8,1')->name('feedback');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap']);
Route::get('/robots.txt', [SiteController::class, 'robots']);

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/{slug}.html', [SiteController::class, 'legacy'])->where('slug', '[a-z0-9-]+'); // old URLs → clean URLs
Route::get('/{slug}', [SiteController::class, 'tool'])->where('slug', '[a-z0-9-]+')->name('tool');
