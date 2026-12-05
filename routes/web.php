<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApprentissageController;
use App\Http\Controllers\CompteController;
use App\Http\Controllers\SecuriteController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/connexion', 'connexion')->name('login');
    Route::view('/inscription', 'inscription')->name('inscription');
    Route::post('/connexion', [CompteController::class, 'connecter'])->middleware('throttle:5,1');
    Route::post('/inscription', [CompteController::class, 'inscrire'])->middleware('throttle:5,1');
    Route::view('/mot-de-passe-oublie', 'mot-de-passe-oublie')->name('oubli');
    Route::post('/mot-de-passe-oublie', [CompteController::class, 'demanderLien'])->middleware('throttle:3,1,oubli');
    Route::get('/reinitialiser/{token}', [CompteController::class, 'formulaireReinitialisation'])->name('reinitialisation');
    Route::post('/reinitialiser', [CompteController::class, 'reinitialiser'])->middleware('throttle:5,1,reinit')->name('reinitialiser');
});

Route::middleware('guest')->group(function () {
    Route::get('/a2f', [SecuriteController::class, 'formulaireCode'])->name('a2f');
    Route::post('/a2f', [SecuriteController::class, 'verifierCode'])->middleware('throttle:10,1,a2f');
});

Route::middleware('auth')->group(function () {
    Route::get('/profil/securite', [SecuriteController::class, 'page'])->name('securite');
    Route::post('/profil/a2f/preparer', [SecuriteController::class, 'preparerA2f'])->middleware('throttle:6,1,a2fprep')->name('a2f.preparer');
    Route::post('/profil/a2f', [SecuriteController::class, 'activerA2f'])->middleware('throttle:10,1,a2factiver')->name('a2f.activer');
    Route::delete('/profil/a2f', [SecuriteController::class, 'desactiverA2f'])->middleware('throttle:6,1,a2foff')->name('a2f.desactiver');
    Route::delete('/profil/appareils', [SecuriteController::class, 'deconnecterAppareils'])->name('appareils');
});

// Pages légales : accessibles à tout le monde
Route::view('/mentions-legales', 'legal.mentions')->name('mentions');
Route::view('/conditions-utilisation', 'legal.cgu')->name('cgu');
Route::view('/confidentialite', 'legal.confidentialite')->name('confidentialite');

// Lien signé reçu par e-mail : utilisable même sans être connecté sur cet appareil.
Route::get('/confirmer-email/{user}', [CompteController::class, 'confirmerEmail'])
    ->middleware(['signed', 'throttle:10,1,confirmer'])->whereNumber('user')->name('email.confirmer');

Route::middleware('auth')->group(function () {
    Route::get('/', [ApprentissageController::class, 'accueil'])->name('accueil');
    Route::post('/objectif', [ApprentissageController::class, 'objectif'])->name('objectif');
    Route::view('/cours', 'cours')->name('cours');
    Route::get('/cours/{slug}', [ApprentissageController::class, 'lecon'])->name('lecon');
    Route::get('/conjugaison', [ApprentissageController::class, 'conjugaison'])->name('conjugaison');
    Route::get('/dictee', [ApprentissageController::class, 'dictee'])->name('dictee');
    Route::get('/revision', [ApprentissageController::class, 'revision'])->name('revision');
    Route::get('/classement', [ApprentissageController::class, 'classement'])->name('classement');
    Route::put('/profil/classement', [CompteController::class, 'modifierClassement'])->name('profil.classement');
    Route::post('/repondre', [ApprentissageController::class, 'repondre'])->name('repondre');
    Route::post('/deconnexion', [CompteController::class, 'deconnecter'])->name('deconnexion');
    Route::get('/profil', [CompteController::class, 'profil'])->name('profil');
    Route::put('/profil/rappel', [CompteController::class, 'modifierRappel'])->name('profil.rappel');
    Route::get('/profil/donnees', [CompteController::class, 'exporter'])->name('profil.donnees');
    Route::delete('/profil', [CompteController::class, 'supprimer'])->middleware('throttle:5,1,suppression');
    Route::put('/profil', [CompteController::class, 'modifierProfil'])->middleware('throttle:6,1,profil');
    Route::put('/profil/mot-de-passe', [CompteController::class, 'modifierMotDePasse'])->middleware('throttle:6,1,motdepasse')->name('profil.mot-de-passe');
});

Route::middleware(['auth', 'can:admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin');
    Route::post('/lecons', [AdminController::class, 'creerLecon'])->name('admin.lecons');
    Route::get('/lecons/{id}', [AdminController::class, 'lecon'])->whereNumber('id')->name('admin.lecon');
    Route::put('/lecons/{id}', [AdminController::class, 'modifierLecon'])->whereNumber('id');
    Route::delete('/lecons/{id}', [AdminController::class, 'supprimerLecon'])->whereNumber('id');
    Route::post('/lecons/{id}/questions', [AdminController::class, 'creerQuestion'])->whereNumber('id')->name('admin.questions');
    Route::put('/questions/{id}', [AdminController::class, 'modifierQuestion'])->whereNumber('id')->name('admin.question');
    Route::delete('/questions/{id}', [AdminController::class, 'supprimerQuestion'])->whereNumber('id');
    Route::post('/dictees', [AdminController::class, 'creerDictee'])->name('admin.dictees');
    Route::put('/dictees/{id}', [AdminController::class, 'modifierDictee'])->whereNumber('id')->name('admin.dictee');
    Route::delete('/dictees/{id}', [AdminController::class, 'supprimerDictee'])->whereNumber('id');
});
