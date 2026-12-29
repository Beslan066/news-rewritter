<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PromptController;
use App\Http\Controllers\SourceController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PublishChannelController;
use App\Http\Controllers\PublicPageController;


use Illuminate\Support\Facades\Route;

Route::post('/webhooks/yookassa', [BillingController::class, 'webhook'])->name('webhooks.yookassa');


Route::get('/', function () {
    $plans = \App\Http\Controllers\BillingController::getPlans();
    return view('welcome', compact('plans'));
})->name('home');


Route::get('/about', [PublicPageController::class, 'about'])->name('about');
Route::get('/contacts', [PublicPageController::class, 'contacts'])->name('contacts');
Route::get('/news', [PublicPageController::class, 'newsIndex'])->name('news.index');
Route::get('/news/{slug}', [PublicPageController::class, 'newsShow'])->name('news.show');
Route::get('/pricing', [PublicPageController::class, 'pricing'])->name('pricing');
Route::get('/sitemap.xml', [PublicPageController::class, 'sitemap'])->name('sitemap');
Route::view('/terms', 'legal.terms')->name('legal.terms');
Route::view('/privacy', 'legal.privacy')->name('legal.privacy');
Route::view('/requisites', 'legal.requisites')->name('legal.requisites');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [ArticleController::class, 'index'])->name('dashboard');
    Route::resource('sources', SourceController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::patch('/sources/{source}/toggle', [SourceController::class, 'toggle'])->name('sources.toggle');

    Route::resource('prompts', PromptController::class)->only(['index', 'store', 'update', 'destroy']);


    Route::resource('channels', PublishChannelController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::post('/articles/{article}/publish', [PublishChannelController::class, 'publishArticle'])->name('articles.publish');

    Route::patch('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
    Route::post('/articles/{article}/regenerate', [ArticleController::class, 'regenerate'])->name('articles.regenerate');

    Route::post('/articles/{article}/image', [ArticleController::class, 'uploadImage'])->name('articles.image.upload');
    Route::delete('/articles/{article}/image', [ArticleController::class, 'deleteImage'])->name('articles.image.delete');


    Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/sources/parse-now', [SourceController::class, 'parseNow'])->name('sources.parse-now');
    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing/checkout', [BillingController::class, 'checkout'])->name('billing.checkout');
    });


        Route::get('/dashboard/contacts', [ArticleController::class, 'contacts'])->name('dashboard.contacts');



    Route::middleware(['auth','verified' ,'admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/stats', [AdminController::class, 'liveStats'])->name('stats');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users/{user}/grant', [AdminController::class, 'grantPlan'])->name('users.grant');
        Route::patch('/users/{user}/discount', [AdminController::class, 'updateDiscount'])->name('users.discount');
        Route::post('/users/{user}/toggle', [AdminController::class, 'toggleActive'])->name('users.toggle');
    });


require __DIR__.'/auth.php';
