<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BordereauLivraisonController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\DevisController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StockController;


Route::get('/', function () {
    return view('auth/login');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('home');
    })->name('dashboard');
});

Route::get('/', function () {
    return view('home');
})->name('home');


// === Routes protégées par authentification ===
Route::middleware(['auth'])->group(function () {

    // Route pour stock
    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');

    // BordereauLivraison
    Route::controller(BordereauLivraisonController::class)->prefix('bordereaux')->group(function () {
        Route::get('/', 'index')->name('bordereaux.index');
        Route::get('/create', 'create')->name('bordereaux.create');
        Route::post('/', 'store')->name('bordereaux.store');
        Route::get('/{id}/edit', 'edit')->where('id', '[0-9]+')->name('bordereaux.edit');
        Route::put('/{id}', 'update')->name('bordereaux.update');
        Route::delete('/{id}', 'destroy')->name('bordereaux.destroy');
        Route::get('/{id}', 'show')->where('id', '[0-9]+')->name('bordereaux.show');
        // Routes spéciales
        Route::get('/from-devis/{id}', 'fromDevis')->name('bordereaux.fromDevis');
        Route::post('/store-from-devis', 'storeFromDevis')->name('bordereaux.storeFromDevis');
        Route::get('/{id}/download', 'downloadPdf')->name('bordereaux.download');
    });




    // Catégories
    Route::controller(CategorieController::class)->prefix('categories')->group(function () {
        Route::get('/', 'index')->name('categories.index');
        Route::get('/create', 'create')->name('categories.create');
        Route::post('/', 'store')->name('categories.store');
        Route::get('/{id}/edit', 'edit')->where('id', '[0-9]+')->name('categories.edit');
        Route::put('/{id}', 'update')->name('categories.update');
        Route::delete('/{id}', 'destroy')->name('categories.destroy');
        Route::get('/{id}', 'show')->where('id', '[0-9]+')->name('categories.show');
        Route::get('/getformdetails', 'getformdetails')->name('categories.getformdetails');
    });

    // Devis
    Route::controller(DevisController::class)->prefix('devis')->group(function () {
        Route::get('/', 'index')->name('devis.index');
        Route::get('/devis/create', [DevisController::class, 'create'])->name('devis.create');
        Route::get('/create', 'create')->name('devis.create');
        Route::post('/', 'store')->name('devis.store');
        Route::get('/{id}/edit', 'edit')->name('devis.edit'); // ✅ ajout de la route edit
        Route::put('/{id}', [DevisController::class, 'update'])->name('devis.update');
        Route::delete('/{id}', 'destroy')->name('devis.destroy');
        Route::get('/{id}', 'show')->where('id', '[0-9]+')->name('devis.show');
        Route::get('/getformdetails', 'getformdetails')->name('devis.getformdetails');
        Route::get('/{id}/download', 'downloadPdf')->name('devis.downloadPdf');
        Route::get('/devis/{id}/download', [DevisController::class, 'downloadPdf'])->name('devis.download');
    });

    Route::controller(FactureController::class)->prefix('factures')->group(function () {
        Route::get('/', 'index')->name('factures.index');
        Route::get('/create', 'create')->name('factures.create');
        Route::post('/', 'store')->name('factures.store');
        Route::put('/{id}', 'update')->name('factures.update');
        Route::get('/{id}/edit', 'edit')->where('id', '[0-9]+')->name('factures.edit');
        Route::delete('/{id}', 'destroy')->name('factures.destroy');
        Route::get('/{id}', 'show')->where('id', '[0-9]+')->name('factures.show');
        Route::get('/getformdetails', 'getformdetails')->name('factures.getformdetails');
        Route::get('/factures/from-devis/{id}', [FactureController::class, 'fromDevis'])->name('factures.fromDevis');
        Route::get('/factures/{id}/download', [FactureController::class, 'downloadPdf'])->name('factures.download');

    });


    // Produits
    Route::controller(ProduitController::class)->prefix('produits')->group(function () {
        Route::get('/', 'index')->name('produits.index');
        Route::get('/create', 'create')->name('produits.create');
        Route::post('/', 'store')->name('produits.store');
        Route::get('/{id}/edit', 'edit')->where('id', '[0-9]+')->name('produits.edit');
        Route::put('/{id}', 'update')->name('produits.update');
        Route::delete('/{id}', 'destroy')->name('produits.destroy');
        Route::get('/{id}', 'show')->where('id', '[0-9]+')->name('produits.show');
        Route::get('/getformdetails', 'getformdetails')->name('produits.getformdetails');
    });

    // Users (protégés sauf login/logout)
    Route::controller(UserController::class)->prefix('users')->group(function () {
        Route::get('/', 'index')->name('users.index');
        Route::get('/create', 'create')->name('users.create');
        Route::post('/', 'store')->name('users.store');
        Route::put('/{id}', 'update')->name('users.update');
        Route::delete('/{id}', 'destroy')->name('users.destroy');
        Route::get('/{id}', 'show')->where('id', '[0-9]+')->name('users.show');
        Route::get('/getformdetails', 'getformdetails')->name('users.getformdetails');
    });
});
