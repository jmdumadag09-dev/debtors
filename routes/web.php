<?php

use App\Http\Controllers\DebtorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/debtors', [LoanController::class, 'index'])
    ->name('debtors.index');

Route::resource('debtors', DebtorController::class)->only(['index', 'show']);
