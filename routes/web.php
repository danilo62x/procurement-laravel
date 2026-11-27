<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Site público — portal do fornecedor ─────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/oportunidades', [SiteController::class, 'opportunities'])->name('opportunities');
Route::get('/oportunidade/{slug}', [SiteController::class, 'opportunity'])->name('opportunity');
Route::get('/cadastro-fornecedor', [SiteController::class, 'supplierSignup'])->name('supplier-signup');
Route::get('/politica', [SiteController::class, 'policy'])->name('policy');

// ─── Autenticação (só visitante, layout em branco) ───────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Compras (sidebar + topbar, auth-gated mock) ─────────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/requisicoes', [AppController::class, 'requests'])->name('app.requests');
    Route::get('/app/requisicoes/{id}', [AppController::class, 'requestDetail'])->name('app.request');
    Route::get('/app/cotacoes', [AppController::class, 'quotes'])->name('app.quotes');
    Route::get('/app/cotacoes/{id}', [AppController::class, 'quoteMap'])->name('app.quote');
    Route::get('/app/pedidos', [AppController::class, 'orders'])->name('app.orders');
    Route::get('/app/fornecedores', [AppController::class, 'suppliers'])->name('app.suppliers');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ─────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
