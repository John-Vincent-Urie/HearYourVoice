<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\FeedbackController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/user/feedback');

Route::prefix('user')->name('user.')->controller(FeedbackController::class)->group(function () {
    Route::get('/feedback', 'create')->name('feedback.create');
    Route::post('/feedback', 'store')->name('feedback.store');
    Route::get('/feedback/status', 'statusLookup')->name('feedback.status.lookup');
    Route::post('/feedback/status', 'lookupStatus')->name('feedback.status.lookup.submit');
    Route::get('/feedback/status/{reference}/{token}', 'showStatus')->name('feedback.status.show');
    Route::get('/feedback/thank-you/{reference}', 'thankYou')->name('feedback.thank-you');
    Route::get('/feedback/edit/{reference}/{token}', 'edit')->name('feedback.edit');
    Route::put('/feedback/edit/{reference}/{token}', 'update')->name('feedback.update');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('logout')
        ->middleware('admin.auth');

    Route::middleware('admin.auth')->controller(FeedbackController::class)->group(function (): void {
        Route::redirect('/', '/admin/feedback')->name('dashboard');
        Route::get('/feedback', 'adminIndex')->name('feedback.index');
        Route::get('/feedback/reports', 'reports')->name('feedback.reports');
        Route::get('/feedback/trash', 'trash')->name('feedback.trash');
        Route::patch('/feedback/{id}/restore', 'restore')->name('feedback.restore');
        Route::delete('/feedback/{id}/force', 'forceDelete')->name('feedback.force-delete');
        Route::put('/feedback/{feedback}/status', 'updateStatus')->name('feedback.status');
        Route::delete('/feedback/{feedback}', 'destroy')->name('feedback.destroy');
        Route::get('/feedback/{feedback}', 'adminShow')->name('feedback.show');
    });
});
