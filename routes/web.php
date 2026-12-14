<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/report/download', [PortfolioController::class, 'downloadReport'])->name('portfolio.report.download');
