<?php

use App\Http\Controllers\AbonnementController;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApprovisionnementController;
use App\Http\Controllers\ComptabiliteController;
use App\Http\Controllers\DepenseController;
use App\Http\Controllers\ParametreController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\VenteController;
use Illuminate\Support\Facades\Route;

Route::get('/', AccueilController::class)->name('accueil');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('/demo', [AuthController::class, 'demo'])->name('demo')->middleware('throttle:20,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});

// Appel serveur-à-serveur de CinetPay : pas de session, pas de CSRF.
Route::post('/abonnement/webhook', [AbonnementController::class, 'webhook'])->name('abonnement.webhook');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Toujours accessible, même abonnement expiré, sinon impossible de payer pour se réactiver.
    Route::middleware('role:gerant')->group(function () {
        Route::get('/abonnement', [AbonnementController::class, 'index'])->name('abonnement.index');
        Route::post('/abonnement/payer', [AbonnementController::class, 'payer'])->name('abonnement.payer');
    });
    Route::middleware('superadmin')->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
        Route::post('/admin/boutiques/{boutique}/prolonger', [AdminController::class, 'prolonger'])->name('admin.prolonger');
        Route::post('/admin/boutiques/{boutique}/mot-de-passe', [AdminController::class, 'reinitialiserGerant'])->name('admin.mot-de-passe');
    });

    Route::get('/abonnement/retour', [AbonnementController::class, 'retour'])->name('abonnement.retour');

    // Paramètres : accessibles même abonnement expiré (corriger son numéro, son mot de passe…).
    Route::get('/parametres', [ParametreController::class, 'index'])->name('parametres.index');
    Route::put('/parametres/compte', [ParametreController::class, 'compte'])->name('parametres.compte');
    Route::middleware('role:gerant')->group(function () {
        Route::put('/parametres/boutique', [ParametreController::class, 'boutique'])->name('parametres.boutique');
        Route::post('/parametres/demarrage/masquer', [ParametreController::class, 'masquerDemarrage'])->name('parametres.demarrage.masquer');
    });

    Route::middleware('abonnement.actif')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/produits', [ProduitController::class, 'index'])->name('produits.index');
        Route::get('/ventes', [VenteController::class, 'index'])->name('ventes.index');
        Route::get('/ventes/creer', [VenteController::class, 'create'])->name('ventes.create');
        Route::post('/ventes', [VenteController::class, 'store'])->name('ventes.store');
        Route::get('/ventes/{vente}', [VenteController::class, 'show'])->name('ventes.show');
        Route::get('/ventes/{vente}/pdf', [VenteController::class, 'pdf'])->name('ventes.pdf');

        Route::middleware('role:gerant')->group(function () {
            Route::get('/produits/creer', [ProduitController::class, 'create'])->name('produits.create');
            Route::post('/produits', [ProduitController::class, 'store'])->name('produits.store');
            Route::get('/produits/{produit}/modifier', [ProduitController::class, 'edit'])->name('produits.edit');
            Route::put('/produits/{produit}', [ProduitController::class, 'update'])->name('produits.update');
            Route::delete('/produits/{produit}', [ProduitController::class, 'destroy'])->name('produits.destroy');

            Route::get('/categories', [CategorieController::class, 'index'])->name('categories.index');
            Route::post('/categories', [CategorieController::class, 'store'])->name('categories.store');
            Route::put('/categories/{categorie}', [CategorieController::class, 'update'])->name('categories.update');
            Route::delete('/categories/{categorie}', [CategorieController::class, 'destroy'])->name('categories.destroy');

            Route::get('/rapports', [RapportController::class, 'index'])->name('rapports.index');

            Route::get('/approvisionnements', [ApprovisionnementController::class, 'index'])->name('approvisionnements.index');
            Route::get('/approvisionnements/creer', [ApprovisionnementController::class, 'create'])->name('approvisionnements.create');
            Route::post('/approvisionnements', [ApprovisionnementController::class, 'store'])->name('approvisionnements.store');
            Route::get('/approvisionnements/{approvisionnement}', [ApprovisionnementController::class, 'show'])->name('approvisionnements.show');

            Route::get('/depenses', [DepenseController::class, 'index'])->name('depenses.index');
            Route::post('/depenses', [DepenseController::class, 'store'])->name('depenses.store');
            Route::delete('/depenses/{depense}', [DepenseController::class, 'destroy'])->name('depenses.destroy');

            Route::get('/comptabilite', [ComptabiliteController::class, 'index'])->name('comptabilite.index');
            Route::get('/comptabilite/export', [ComptabiliteController::class, 'export'])->name('comptabilite.export');

            Route::get('/utilisateurs', [UtilisateurController::class, 'index'])->name('utilisateurs.index');
            Route::post('/utilisateurs', [UtilisateurController::class, 'store'])->name('utilisateurs.store');
            Route::post('/utilisateurs/{utilisateur}/mot-de-passe', [UtilisateurController::class, 'reinitialiser'])->name('utilisateurs.reinitialiser');
            Route::delete('/utilisateurs/{utilisateur}', [UtilisateurController::class, 'destroy'])->name('utilisateurs.destroy');
        });
    });
});
