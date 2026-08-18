<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\QrGeneratorController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| iTrack QR Generator
|--------------------------------------------------------------------------
*/

Route::get(
    '/',
    [QrGeneratorController::class, 'index']
)->name('generator.index');

Route::post(
    '/generate-qr',
    [QrGeneratorController::class, 'generate']
)->name('generator.generate');

Route::get(
    '/qr-codes/{qrCode}/download',
    [QrGeneratorController::class, 'download']
)->name('generator.download');


/*
|--------------------------------------------------------------------------
| Existing Contact Search API
|--------------------------------------------------------------------------
*/

Route::get(
    'contacts/search',
    [ContactController::class, 'search']
)->name('contacts.search');

Route::get(
    'contacts/{contact}/data',
    [ContactController::class, 'data']
)->name('contacts.data');

/*
|--------------------------------------------------------------------------
| Company Data API
|--------------------------------------------------------------------------
*/

Route::get(
    'companies/{company}/data',
    [ContactController::class, 'companyData']
)->name('companies.data');


/*
|--------------------------------------------------------------------------
| Existing management routes
|--------------------------------------------------------------------------
|
| We keep these available internally for now.
| They are no longer the main user workflow.
|
*/

Route::resource('companies', CompanyController::class)
    ->only([
        'index',
        'create',
        'store',
        'edit',
        'update',
    ]);

Route::patch(
    'companies/{company}/toggle-status',
    [CompanyController::class, 'toggleStatus']
)->name('companies.toggle-status');


Route::resource('contacts', ContactController::class)
    ->only([
        'index',
        'create',
        'store',
        'show',
        'edit',
        'update',
    ]);