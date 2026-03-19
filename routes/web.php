<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\InvitationController;

/**
 * --------------------------------------------------------------------------
 * Core Web Routes
 * --------------------------------------------------------------------------
 * This file binds HTTP endpoints to specific controller routines.
 * Middlewares applied in 'web' are active here ensuring sessions & CSRF.
 */

Route::get('/', function () {
    return view('welcome');
});

/**
 * Main application dashboard rendering.
 * Serves contextual data based on the authenticated user's authorization role.
 */
Route::get('/dashboard', function () {
    /** @var \App\Models\User $user */
    $user = auth()->user();
    
    $data = [];

    // Fetch analytics data scoped to the user's role
    if ($user->isSuperAdmin()) {
        $data['clients'] = \App\Models\Company::withCount(['users', 'shortUrls', 'shortUrlClicks as hits_count'])
            ->latest()
            ->get();

        $data['urls'] = \App\Models\ShortUrl::with(['user', 'company'])
            ->withCount('clicks')
            ->latest()
            ->get();
    } elseif ($user->isAdmin()) {
        $data['team'] = \App\Models\User::where('company_id', $user->company_id)
            ->withCount(['shortUrls', 'shortUrlClicks as hits_count'])
            ->get();

        $data['urls'] = \App\Models\ShortUrl::with(['user'])
            ->where('company_id', $user->company_id)
            ->withCount('clicks')
            ->latest()
            ->get();
    } else {
        $data['urls'] = \App\Models\ShortUrl::where('user_id', $user->id)
            ->withCount('clicks')
            ->latest()
            ->get();
    }

    return view('dashboard', $data);
})->middleware(['auth', 'verified'])->name('dashboard');

/**
 * Protected Authentication Routes
 */
Route::middleware('auth')->group(function () {
    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Invitation Provisioning
    Route::get('/invitations/create', [InvitationController::class, 'create'])->name('invitations.create');
    Route::post('/invitations', [InvitationController::class, 'store'])->name('invitations.store');

    // Short URL Generation
    Route::post('/urls', [ShortUrlController::class, 'store'])->name('urls.store');
});

/**
 * Public Onboarding / Registration via Secure Tokens
 */
Route::middleware(['guest'])->group(function () {
    Route::get('/register/{token}', [InvitationController::class, 'accept'])->name('invitations.accept');
    Route::post('/register/{token}', [InvitationController::class, 'register'])->name('invitations.register');
});

// Load the default authentication boilerplate routes (e.g., login/logout)
require __DIR__.'/auth.php';

/**
 * Dynamic Catch-All Redirect Interceptor
 * 
 * Must remain at the absolute bottom. Validates shortened 
 * alphanumeric hashes and dispatches them to their external destination.
 */
Route::get('/{shortCode}', [ShortUrlController::class, 'redirect'])->name('urls.redirect');
