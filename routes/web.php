<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

/* ---------- Admin ---------- */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:10,1,admin-login');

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

        /* e-Mitra services (Phase 7) */
        Route::resource('services', Admin\ServiceController::class)->except('show');
        Route::patch('services/{service}/status', [Admin\ServiceController::class, 'status'])->name('services.status');
        Route::post('services/{service}/answers', [Admin\ServiceController::class, 'storeAnswer'])->name('services.answers.store');
        Route::put('answers/{answer}', [Admin\ServiceController::class, 'updateAnswer'])->name('answers.update');
        Route::delete('answers/{answer}', [Admin\ServiceController::class, 'destroyAnswer'])->name('answers.destroy');
        Route::post('services/{service}/videos', [Admin\ServiceController::class, 'storeVideo'])->name('services.videos.store');
        Route::delete('videos/{video}', [Admin\ServiceController::class, 'destroyVideo'])->name('videos.destroy');
        Route::resource('service-categories', Admin\ServiceCategoryController::class)->except('show')->parameters(['service-categories' => 'category']);
        Route::resource('glossary', Admin\GlossaryController::class)->except('show')->parameters(['glossary' => 'term']);
        Route::get('questions', [Admin\QuestionController::class, 'index'])->name('questions.index');
        Route::post('questions/{question}/answer', [Admin\QuestionController::class, 'answer'])->name('questions.answer');
        Route::patch('questions/{question}/status', [Admin\QuestionController::class, 'status'])->name('questions.status');
        Route::delete('questions/{question}', [Admin\QuestionController::class, 'destroy'])->name('questions.destroy');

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
// each limit has its own name: without one, all throttled routes share a single counter per IP
Route::get('/visit', [SiteController::class, 'visit'])->middleware('throttle:60,1,visit')->name('visit');
Route::post('/feedback', [SiteController::class, 'feedback'])->middleware('throttle:8,1,feedback')->name('feedback');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap']);
Route::get('/robots.txt', [SiteController::class, 'robots']);
Route::get('/llms.txt', [SiteController::class, 'llms']);

/* e-Mitra services: one URL per language (/services/x and /hi/services/x) */
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/hi/services', [ServiceController::class, 'index'])->name('services.index.hi');
Route::get('/services/search', [ServiceController::class, 'searchJson'])->middleware('throttle:90,1,svc-search')->name('services.search');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('services.show');
Route::get('/hi/services/{slug}', [ServiceController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('services.show.hi');
Route::post('/services/{slug}/ask', [ServiceController::class, 'ask'])->where('slug', '[a-z0-9-]+')->middleware('throttle:10,1,svc-ask')->name('services.ask');

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/{slug}.html', [SiteController::class, 'legacy'])->where('slug', '[a-z0-9-]+'); // old URLs → clean URLs
Route::get('/{slug}', [SiteController::class, 'tool'])->where('slug', '[a-z0-9-]+')->name('tool');
