<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Login admin
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'show'])->name('login');
    Route::post('/admin/login', [LoginController::class, 'login'])->name('login.attempt');
});

// Panel admin
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/portofolio');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::resource('portofolio', PortfolioController::class)
        ->except('show')
        ->parameters(['portofolio' => 'portfolio'])
        ->names('portfolios');
    Route::patch('/portofolio/{portfolio}/toggle', [PortfolioController::class, 'toggle'])->name('portfolios.toggle');

    Route::get('/akun', [AccountController::class, 'edit'])->name('account');
    Route::put('/akun', [AccountController::class, 'update'])->name('account.update');
});
