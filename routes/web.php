<?php
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ActualiteController as AdminActualiteController;
use App\Http\Controllers\Admin\EvenementController as AdminEvenementController;
use App\Http\Controllers\Admin\ProgrammeController as AdminProgrammeController;
use App\Http\Controllers\Admin\AppelAProjetController as AdminAppelAProjetController;
use App\Http\Controllers\Admin\PartenaireController as AdminPartenaireController;
use App\Http\Controllers\Admin\ProjetIncubeController as AdminProjetIncubeController;
use App\Http\Controllers\Admin\CandidatureController as AdminCandidatureController;
use App\Http\Controllers\Admin\MessageContactController as AdminMessageContactController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProgrammeController;
use App\Http\Controllers\AppelAProjetController;
use App\Http\Controllers\CandidatureController;
use App\Http\Controllers\ProjetIncubeController;
use App\Http\Controllers\ActualiteController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\PartenaireController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProfileController;


// Pages principales
Route::get('/', [PageController::class, 'accueil'])->name('accueil');
Route::get('/a-propos', [PageController::class, 'apropos'])->name('apropos');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');

// Programmes
Route::get('/programmes', [ProgrammeController::class, 'index'])->name('programmes.index');
Route::get('/programmes/{slug}', [ProgrammeController::class, 'show'])->name('programmes.show');

// Appels à projets
Route::get('/appels-a-projets', [AppelAProjetController::class, 'index'])->name('appels.index');
Route::get('/appels-a-projets/{slug}', [AppelAProjetController::class, 'show'])->name('appels.show');

// Candidature
Route::post('/candidatures', [CandidatureController::class, 'store'])->middleware('throttle:5,1')->name('candidatures.store');

// Projets incubés
Route::get('/projets-incubes', [ProjetIncubeController::class, 'index'])->name('projets.index');

// Actualités
Route::get('/actualites', [ActualiteController::class, 'index'])->name('actualites.index');
Route::get('/actualites/{slug}', [ActualiteController::class, 'show'])->name('actualites.show');

// Événements
Route::get('/evenements', [EvenementController::class, 'index'])->name('evenements.index');

// Partenaires
Route::get('/partenaires', [PartenaireController::class, 'index'])->name('partenaires.index');

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

// Newsletter
Route::post('/newsletter', [NewsletterController::class, 'store'])->middleware('throttle:5,1')->name('newsletter.store');

// Dashboard
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard');

// Profil utilisateur
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// Espace Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('actualites', AdminActualiteController::class);
    Route::resource('evenements', AdminEvenementController::class);
    Route::resource('programmes', AdminProgrammeController::class);
    Route::resource('appels-a-projets', AdminAppelAProjetController::class)
        ->parameters(['appels-a-projets' => 'appelAProjet']);
    Route::resource('projets-incubes', AdminProjetIncubeController::class)
        ->parameters(['projets-incubes' => 'projetIncube']);
    Route::resource('partenaires', AdminPartenaireController::class);
    Route::resource('users', UserController::class)->except(['show', 'edit', 'update']);

    Route::get('candidatures', [AdminCandidatureController::class, 'index'])->name('candidatures.index');
    Route::get('candidatures/{candidature}', [AdminCandidatureController::class, 'show'])->name('candidatures.show');
    Route::patch('candidatures/{candidature}/statut', [AdminCandidatureController::class, 'updateStatut'])->name('candidatures.statut');
    Route::delete('candidatures/{candidature}', [AdminCandidatureController::class, 'destroy'])->name('candidatures.destroy');

    Route::get('messages', [AdminMessageContactController::class, 'index'])->name('messages.index');
    Route::get('messages/{messageContact}', [AdminMessageContactController::class, 'show'])->name('messages.show');
    Route::delete('messages/{messageContact}', [AdminMessageContactController::class, 'destroy'])->name('messages.destroy');
});
// Authentification (déjà générée par Breeze)
require __DIR__.'/auth.php';