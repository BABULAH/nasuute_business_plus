
<?php 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BordereauLivraisonController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\DevisController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\UserController;

// Routes pour le contrôleur BordereauLivraisonController
Route::get('/bordereau_livraisons', [BordereauLivraisonController::class, 'index']);
Route::post('/bordereau_livraisons', [BordereauLivraisonController::class, 'store']);
Route::put('/bordereau_livraisons/{id}', [BordereauLivraisonController::class, 'update']);
Route::delete('/bordereau_livraisons/{id}', [BordereauLivraisonController::class, 'destroy']);
Route::get('/bordereau_livraisons/{id}', [BordereauLivraisonController::class, 'show'])->where('id', '[0-9]+');
Route::get('/bordereau_livraisons/getformdetails', [BordereauLivraisonController::class, 'getformdetails']);

// Routes pour le contrôleur CategorieController
Route::get('/categories', [CategorieController::class, 'index']);
Route::post('/categories', [CategorieController::class, 'store']);
Route::put('/categories/{id}', [CategorieController::class, 'update']);
Route::delete('/categories/{id}', [CategorieController::class, 'destroy']);
Route::get('/categories/{id}', [CategorieController::class, 'show'])->where('id', '[0-9]+');
Route::get('/categories/getformdetails', [CategorieController::class, 'getformdetails']);

// Routes pour le contrôleur DevisController
Route::get('/devis', [DevisController::class, 'index']);
Route::post('/devis', [DevisController::class, 'store']);
Route::put('/devis/{id}', [DevisController::class, 'update']);
Route::delete('/devis/{id}', [DevisController::class, 'destroy']);
Route::get('/devis/{id}', [DevisController::class, 'show'])->where('id', '[0-9]+');
Route::get('/devis/getformdetails', [DevisController::class, 'getformdetails']);

// Routes pour le contrôleur FactureController
Route::get('/factures', [FactureController::class, 'index']);
Route::post('/factures', [FactureController::class, 'store']);
Route::put('/factures/{id}', [FactureController::class, 'update']);
Route::delete('/factures/{id}', [FactureController::class, 'destroy']);
Route::get('/factures/{id}', [FactureController::class, 'show'])->where('id', '[0-9]+');
Route::get('/factures/getformdetails', [FactureController::class, 'getformdetails']);

// Routes pour le contrôleur ProduitController
Route::get('/produits', [ProduitController::class, 'index']);
Route::post('/produits', [ProduitController::class, 'store']);
Route::put('/produits/{id}', [ProduitController::class, 'update']);
Route::delete('/produits/{id}', [ProduitController::class, 'destroy']);
Route::get('/produits/{id}', [ProduitController::class, 'show'])->where('id', '[0-9]+');
Route::get('/produits/getformdetails', [ProduitController::class, 'getformdetails']);

// Routes pour le contrôleur UserController
Route::get('/users', [UserController::class, 'index']);
Route::post('/users', [UserController::class, 'store']);
Route::put('/users/{id}', [UserController::class, 'update']);
Route::delete('/users/{id}', [UserController::class, 'destroy']);
Route::get('/users/{id}', [UserController::class, 'show'])->where('id', '[0-9]+');
Route::get('/users/getformdetails', [UserController::class, 'getformdetails']);
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout']);

