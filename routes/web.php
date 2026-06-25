<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\ShowHome ;
use App\Livewire\ShowSoutenir;
use App\Livewire\ShowApropos;
use App\Livewire\ShowMissions;
use App\Livewire\ShowProjets;
use App\Livewire\ShowActions;
use App\Livewire\ShowActualites;
use App\Livewire\ShowContact;
use App\Livewire\ShowMembres;
use App\Livewire\ShowSingleActualite;
use App\Livewire\ShowSingleAction;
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
Route::get('/test-livewire', function() {
    return class_exists(\App\Livewire\ShowHome::class) 
        ? 'La classe Livewire existe et est bien trouvée !' 
        : 'Laravel ne trouve pas la classe. Problème de dossier ou de namespace.';
});
Route::get('/test-simple', function() {
    return 'Le serveur et Laravel fonctionnent !';
});

Route::get('/', ShowHome::class)->name('accueil');
Route::get('/apropos', ShowApropos::class)->name('apropos');
Route::get('/missions', ShowMissions::class)->name('missions');
Route::get('/membres', ShowMembres::class)->name('membres');
Route::get('/actions', ShowActions::class)->name('actions');
Route::get('/actualites', ShowActualites::class)->name('actualites');
Route::get('/contact', ShowContact::class)->name('contact');
Route::get('/soutenir', ShowSoutenir::class)->name('soutenir');
Route::get('/actualite/{slug}',ShowSingleActualite::class)->name('actualite');
Route::get('/action/{slug}',ShowSingleAction::class)->name('action');
