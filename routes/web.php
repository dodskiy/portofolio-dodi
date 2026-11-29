<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/proyek', [PortfolioController::class, 'projects'])->name('projects.index');
Route::get('/proyek/{slug}', [PortfolioController::class, 'projectDetail'])->name('projects.show');
Route::get('/cv/unduh', [PortfolioController::class, 'downloadCv'])->name('cv.download');
Route::post('/kontak', [PortfolioController::class, 'sendContact'])->name('contact.send');
Route::get('/bahasa/{locale}', [PortfolioController::class, 'switchLocale'])
    ->whereIn('locale', ['id', 'en'])
    ->name('locale.switch');

Route::get('/sitemap.xml', [PortfolioController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PortfolioController::class, 'robots'])->name('robots');
