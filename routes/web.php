<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\EmploisFrontendController;
use App\Http\Controllers\EmploisShowController;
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


Route::middleware('auth')->group(function(){

    Route::get('/dashboard', function () {
        return view('Backend.includes.dashboard');
    })->name('home');

Route::resource('specialites', SpecialiteController::class);
Route::resource('enseignants', EnseignantController::class);
Route::resource('matieres', MatiereController::class);
Route::resource('emplois-du-temps', EmploiDuTempsController::class);
Route::resource('seances', SeanceController::class);
Route::get('showem' , [EmploisShowController::class , 'showem'])->name('showem');
Route::resource('contact-messages' , ContactMessageController::class);


});



Route::post('contact', [ContactController::class, 'submitForm'])->name('contact.submit');
Route::get('/' , [WebsiteController::class , 'index'])->name('index');
Route::get('emplois' , [EmploisFrontendController::class , 'emplois'])->name('emplois');







// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/Enseignant.php';
