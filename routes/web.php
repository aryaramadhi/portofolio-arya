<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\TechnologyController;
use App\Http\Controllers\Api\PortfolioApiController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

// Public Website
Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/about', [PortfolioController::class, 'about'])->name('about');
Route::get('/skills', [PortfolioController::class, 'skills'])->name('skills');
Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects.index');
Route::get('/projects/{project}', [PortfolioController::class, 'projectDetail'])->name('projects.show');
Route::get('/contact', [PortfolioController::class, 'contact'])->name('contact');
Route::post('/contact', [PortfolioController::class, 'sendMessage'])
    ->middleware('throttle:3,1')
    ->name('contact.send');

// Public REST API (JSON) - Rate limit 60 req/menit
Route::prefix('api')->middleware('throttle:60,1')->name('api.')->group(function () {
    Route::get('/items', [PortfolioApiController::class, 'projects'])->name('items.index');
    Route::get('/items/{slug}', [PortfolioApiController::class, 'show'])->name('items.show');
    Route::get('/categories', [PortfolioApiController::class, 'categories'])->name('categories.index');
    Route::get('/tags', [PortfolioApiController::class, 'technologies'])->name('tags.index');
});

// Admin Zone
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('projects', ProjectController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show', 'create', 'edit']);
        Route::resource('technologies', TechnologyController::class)->except(['show', 'create', 'edit']);
        Route::resource('skills', SkillController::class)->except(['show', 'create', 'edit']);
        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::patch('/messages/{message}/read', [MessageController::class, 'markAsRead'])->name('messages.read');
        Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    });
});