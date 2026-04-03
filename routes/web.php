<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FormationController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\FormationPublicController;
use App\Http\Controllers\Front\PostPublicController;
use App\Http\Controllers\Front\ContactPublicController;
use App\Http\Controllers\Front\EnrollmentPublicController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;

// ... rest of routes below
// TEST ROUTE - add this first
// Route::get('/test', function () {
//     return 'WORKS';
// });

// ... rest of your imports and routes below
// Public Routes
Route::prefix('{locale}')
    ->where(['locale' => 'fr|en'])
    ->middleware(['setlocale'])
    ->group(function () {

    Route::get('/', [HomeController::class, 'index'])->name('public.home');
    Route::get('/about', [HomeController::class, 'about'])->name('public.about');
    Route::get('/contact', [ContactPublicController::class, 'index'])->name('public.contact');
    Route::post('/contact', [ContactPublicController::class, 'store'])->name('public.contact.send');

    Route::get('/formations', [FormationPublicController::class, 'index'])->name('public.formations.index');
    Route::get('/formations/{slug}', [FormationPublicController::class, 'show'])->name('public.formations.show');

    Route::get('/blog', [PostPublicController::class, 'index'])->name('public.posts.index');
    Route::get('/blog/{slug}', [PostPublicController::class, 'show'])->name('public.posts.show');

    Route::middleware(['auth', 'checkactive'])->group(function () {
        Route::post('/enroll', [EnrollmentPublicController::class, 'store'])->name('public.enroll');
        Route::get('/my-enrollments', [EnrollmentPublicController::class, 'myEnrollments'])->name('public.my-enrollments');
        Route::get('/dashboard', fn() => view('public.pages.dashboard'))->name('public.dashboard');
    });
});

// Auth Routes
Route::middleware(['setlocale'])->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify');
    Route::post('/email/resend', [VerificationController::class, 'resend'])->name('verification.resend');
});

// Root redirect
Route::get('/', fn() => redirect('/fr'));

// Admin Routes
Route::prefix('admin')
    ->middleware(['auth', 'checkactive', 'permission:view-dashboard'])
    ->name('admin.')
    ->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('formations', FormationController::class);
    Route::patch('formations/{formation}/status', [FormationController::class, 'toggleStatus'])->name('formations.status');

    Route::resource('categories', CategoryController::class);
    Route::patch('categories/{category}/toggle', [CategoryController::class, 'toggleStatus'])->name('categories.toggle');

    Route::resource('users', UserController::class);
    Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle');

    Route::resource('sessions', SessionController::class);

    Route::resource('enrollments', EnrollmentController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::patch('enrollments/{enrollment}/status', [EnrollmentController::class, 'updateStatus'])->name('enrollments.status');

    Route::resource('posts', PostController::class);

    Route::resource('contacts', ContactController::class)->only(['index', 'show', 'destroy']);
});