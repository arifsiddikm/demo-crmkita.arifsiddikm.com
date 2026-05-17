<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\SpkController;
use App\Http\Controllers\Admin\NoteController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\CKEditorUploadController;

// Explicit model binding: 'account' segment -> User model
Route::bind('account', fn($value) => \App\Models\User::findOrFail($value));

// =============================================
// PUBLIC ROUTES
// =============================================
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::post('/contact', [LandingController::class, 'sendContact'])->name('contact.send');

// =============================================
// AUTH ROUTES
// =============================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// =============================================
// ADMIN ROUTES (protected)
// =============================================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'active.user'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Clients
    Route::resource('clients', ClientController::class);

    // Projects
    Route::resource('projects', ProjectController::class);

    // Invoices
    Route::resource('invoices', InvoiceController::class);
    Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'downloadPdf'])->name('invoices.pdf');
    Route::patch('/invoices/{invoice}/status', [InvoiceController::class, 'updateStatus'])->name('invoices.status');

    // SPK
    Route::resource('spk', SpkController::class);
    Route::get('/spk/{spk}/pdf', [SpkController::class, 'downloadPdf'])->name('spk.pdf');

    // Notes
    Route::resource('notes', NoteController::class);
    Route::patch('/notes/{note}/pin', [NoteController::class, 'togglePin'])->name('notes.pin');

    // Payment Methods (CRUD)
    Route::resource('payment-methods', PaymentMethodController::class)->except(['show']);
    Route::patch('/payment-methods/{paymentMethod}/toggle', [PaymentMethodController::class, 'toggle'])->name('payment-methods.toggle');

    // CKEditor image upload
    Route::post('/ckeditor/upload', [CKEditorUploadController::class, 'upload'])->name('ckeditor.upload');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Settings (company)
    Route::get('/settings', [SettingController::class, 'index'])->name('settings');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::put('/settings/theme', [SettingController::class, 'updateTheme'])->name('settings.theme');
    Route::put('/settings/signature', [SettingController::class, 'updateSignature'])->name('settings.signature');

    // Accounts (superadmin only)
    Route::resource('accounts', AccountController::class)
        ->except(['show'])
        ->middleware('superadmin');
});
