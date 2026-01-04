<?php

use Illuminate\Support\Facades\Route;

Route::get('/', \App\Livewire\LandingPage::class)->name('home');
Route::get('/articles', \App\Livewire\Public\Articles::class)->name('articles.index');

Route::middleware(['auth', 'verified', 'check.admin'])->group(function () {
    Route::get('/dashboard', \App\Livewire\UserDashboard::class)->name('dashboard');
    Route::get('/reports', \App\Livewire\UserReports::class)->name('report.index');
    Route::get('/reports/create', \App\Livewire\ReportIncident::class)->name('report.create');
    Route::get('/reports/{incident}', \App\Livewire\UserReportShow::class)->name('report.show');
    Route::get('/reports/{incident}/print', [\App\Http\Controllers\ReportsController::class, 'print'])->name('reports.print');
    Route::view('/profile', 'profile')->name('profile');
});

Route::middleware(['auth', 'check.admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', \App\Livewire\Admin\Dashboard::class)->name('dashboard');
    Route::get('/users', \App\Livewire\Admin\Users\Index::class)->name('users.index');
    Route::get('/reports', \App\Livewire\Admin\Reports\Index::class)->name('reports.index');
    Route::get('/reports/{incident}', \App\Livewire\Admin\Reports\Show::class)->name('reports.show');

    // Educational Content
    Route::get('/articles', \App\Livewire\Admin\Articles\Index::class)->name('articles.index');
    Route::get('/articles/create', \App\Livewire\Admin\Articles\Create::class)->name('articles.create');
    Route::get('/articles/{article}/edit', \App\Livewire\Admin\Articles\Edit::class)->name('articles.edit');
});

require __DIR__.'/auth.php';
