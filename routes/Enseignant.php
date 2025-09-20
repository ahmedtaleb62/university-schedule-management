<?php

use App\Http\Controllers\EmploisFrontendController;
use App\Http\Controllers\EmploisShowController;
use App\Http\Controllers\EnseignantEmploiController;
use App\Http\Controllers\EnseignantMatiereController;
use App\Http\Controllers\EnseignatDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpecialiteController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\EmploiDuTempsController;
use App\Http\Controllers\SeanceController;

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



Route::prefix('enseignant')->name('enseignant.')->group(function(){

    Route::middleware('enseignant')->group(function(){
        Route::get('dashboard' , [EnseignatDashboardController::class , 'dashboard'])->name('dashboard');
        Route::resource('matieres' , EnseignantMatiereController::class);
        Route::resource('emplois' , EnseignantEmploiController::class);
    });


    require __DIR__.'/Enseignant_auth.php';


});






