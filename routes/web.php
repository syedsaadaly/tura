<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ProcessStepController;
use App\Http\Controllers\Admin\WhyChooseUsController;
use App\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

// ─────────────────────────────────────────────
// FRONTEND ROUTES
// ─────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');
Route::post('/bulk-order', [HomeController::class, 'submitBulkOrder'])->name('bulk-order.submit');

// ─────────────────────────────────────────────
// ADMIN ROUTES
// ─────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

        Route::resource('services', ServiceController::class)->names([
            'index'   => 'services.index',
            'create'  => 'services.create',
            'store'   => 'services.store',
            'edit'    => 'services.edit',
            'update'  => 'services.update',
            'destroy' => 'services.destroy',
        ]);

        Route::get('/process', [ProcessStepController::class, 'index'])->name('process.index');
        Route::post('/process', [ProcessStepController::class, 'store'])->name('process.store');
        Route::put('/process/{process}', [ProcessStepController::class, 'update'])->name('process.update');
        Route::delete('/process/{process}', [ProcessStepController::class, 'destroy'])->name('process.destroy');

        Route::get('/why', [WhyChooseUsController::class, 'index'])->name('why.index');
        Route::post('/why', [WhyChooseUsController::class, 'store'])->name('why.store');
        Route::put('/why/{why}', [WhyChooseUsController::class, 'update'])->name('why.update');
        Route::delete('/why/{why}', [WhyChooseUsController::class, 'destroy'])->name('why.destroy');

        Route::get('/faqs', [FaqController::class, 'index'])->name('faqs.index');
        Route::post('/faqs', [FaqController::class, 'store'])->name('faqs.store');
        Route::put('/faqs/{faq}', [FaqController::class, 'update'])->name('faqs.update');
        Route::delete('/faqs/{faq}', [FaqController::class, 'destroy'])->name('faqs.destroy');

        Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/inquiries/{inquiry}', [InquiryController::class, 'show'])->name('inquiries.show');
        Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');

        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
    });
});
