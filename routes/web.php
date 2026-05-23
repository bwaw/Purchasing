<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Grouping Route untuk Sistem Purchasing
    Route::get('/purchasing', [PurchaseController::class, 'index'])->name('purchasing.index');
    Route::get('/purchasing/create', [PurchaseController::class, 'create'])->name('purchasing.create');
    Route::post('/purchasing', [PurchaseController::class, 'store'])->name('purchasing.store');

    // Route internal profil bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute User Management (Khusus Admin)
     // Rute User Management Lengkap
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');

       // Rute Verifikasi & Dokumen Approval (Manager / Admin)
    Route::get('/purchasing/approvals', [PurchaseController::class, 'approvalIndex'])->name('purchasing.approvals');
    Route::post('/purchasing/approvals/{id}', [PurchaseController::class, 'approvalAction'])->name('purchasing.approval-action');

    // Rute Tambahan Alur Otorisasi & Cetak Bank
    Route::post('/purchasing/finance/{id}', [PurchaseController::class, 'financeAction'])->name('purchasing.finance-action');
    Route::get('/purchasing/print/{id}', [PurchaseController::class, 'printDocument'])->name('purchasing.print');

    });

require __DIR__.'/auth.php';
