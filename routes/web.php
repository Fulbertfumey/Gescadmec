<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\NiveauController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\BesoinController;

Route::get('/', fn()=>view('welcome'));
Route::get('/connexion',[AuthController::class,'connexionForm']);
Route::post('/connexion',[AuthController::class,'connexion']);
Route::get('/deconnexion',[AuthController::class,'deconnexion']);

Route::middleware(['auth.secretaire'])->group(function(){
    Route::get('/dashboard',[DashboardController::class,'index']);
    Route::resource('etudiants',EtudiantController::class);
    Route::resource('niveaux',NiveauController::class);
    Route::resource('inscriptions',InscriptionController::class);
    Route::resource('paiements',PaiementController::class);
    Route::resource('besoins',BesoinController::class);
});

Route::get('/recus/{paiement}', [PaiementController::class, 'showRecu'])->name('recus.show');

