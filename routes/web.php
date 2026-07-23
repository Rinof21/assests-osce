<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Master\LaptopModels;
use App\Livewire\Master\ChargerTypes;
use App\Livewire\Master\LaptopUnits;
use App\Livewire\Loan\LoanList;
use App\Livewire\Loan\LoanCreate;
use App\Livewire\Loan\LoanReturn;
use App\Livewire\Audit\Incomplete;
use App\Livewire\Audit\History;

use App\Livewire\Dashboard;

Route::view('/', 'welcome');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');

    // Master Data
    Route::get('/master/laptop-models', LaptopModels::class)->name('master.laptop-models');
    Route::get('/master/charger-types', ChargerTypes::class)->name('master.charger-types');
    Route::get('/master/laptop-units', LaptopUnits::class)->name('master.laptop-units');

    // Loans
    Route::get('/loans', LoanList::class)->name('loans.list');
    Route::get('/loans/create', LoanCreate::class)->name('loans.create');
    Route::get('/loans/return/{loan?}', LoanReturn::class)->name('loans.return');

    // Audit & Reports
    Route::get('/audit/incomplete', Incomplete::class)->name('audit.incomplete');
    Route::get('/audit/history', History::class)->name('audit.history');
});

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
