<?php

use App\Http\Controllers\Lti\LtiController;
use App\Http\Controllers\Lti\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('lti.registrations.index'));

// LTI 1.3 protocol endpoints - CSRF exempt because the platform POSTs without a Laravel session
Route::withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)->group(function () {
    Route::post('/lti/login', [LtiController::class, 'login'])->name('lti.login');
    Route::get('/lti/login', [LtiController::class, 'login']);
    Route::post('/lti/launch', [LtiController::class, 'launch'])->name('lti.launch');
    Route::get('/lti/launch', [LtiController::class, 'launch']);
});

// JWKS public key endpoint (GET only, no auth needed)
Route::get('/lti/jwks', [LtiController::class, 'jwks'])->name('lti.jwks');

// Admin: platform registration management
Route::prefix('admin')->name('lti.registrations.')->group(function () {
    Route::get('registrations', [RegistrationController::class, 'index'])->name('index');
    Route::get('registrations/create', [RegistrationController::class, 'create'])->name('create');
    Route::post('registrations', [RegistrationController::class, 'store'])->name('store');
    Route::get('registrations/{registration}', [RegistrationController::class, 'show'])->name('show');
    Route::delete('registrations/{registration}', [RegistrationController::class, 'destroy'])->name('destroy');
});
