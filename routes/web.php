<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BusinessController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


//ROUTES CONTACTS

    // Route::resources('contacts', ContactController::class);
    Route::get('contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::POST('contacts/', [ContactController::class, 'store'])->name('contacts.store');
//

//ROUTES BUSINESS

    Route::get('business/triciashopping', [BusinessController::class, 'triciashopping_index'])->name('business.triciashopping.index');
    Route::get('business/karibu-immo', [BusinessController::class, 'karibu_immo_index'])->name('business.karibuImmo.index');
    Route::get('business/safari-agence', [BusinessController::class, 'safari_agence_index'])->name('business.safariAgence.index');
    Route::get('investisseurs', [BusinessController::class, 'investisseur_index'])->name('investisseur.index');
//


