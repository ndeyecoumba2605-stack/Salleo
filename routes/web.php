<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Chef;
use App\Http\Controllers\Gestion;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Responsable;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

// Redirige vers l'espace correspondant au rôle après la connexion
Route::get('/dashboard', function () {
    /** @var \App\Models\User $user */
    $user = Auth::user();

    return match ($user->role) {
        User::ROLE_ADMIN => redirect()->route('admin.dashboard'),
        User::ROLE_CHEF => redirect()->route('chef.dashboard'),
        default => redirect()->route('responsable.recherche'),
    };
})->middleware(['auth', 'verified', 'approved'])->name('dashboard');

// Page affichée tant que le compte n'a pas été approuvé (ou s'il a été refusé)
Route::middleware(['auth', 'verified'])->get('/compte/en-attente', function () {
    /** @var \App\Models\User $user */
    $user = Auth::user();

    return $user->estApprouve()
        ? redirect()->route('dashboard')
        : view('auth.en-attente', ['user' => $user]);
})->name('compte.attente');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// ----- Recherche et réservation : responsable de classe ET chef de département -----
Route::middleware(['auth', 'verified', 'approved', 'role:responsable,chef_departement'])
    ->prefix('responsable')->name('responsable.')->group(function () {
        Route::get('/recherche', [Responsable\RechercheController::class, 'index'])
            ->name('recherche');
        Route::get('/reservations',
            [Responsable\ReservationController::class, 'index'])
            ->name('reservations.index');
        Route::post('/reservations',
            [Responsable\ReservationController::class, 'store'])
            ->name('reservations.store');
        Route::delete('/reservations/{reservation}',
            [Responsable\ReservationController::class, 'annuler'])
            ->name('reservations.annuler');
        Route::get('/historique',
            [Responsable\ReservationController::class, 'historique'])
            ->name('historique');
    });

// ----- Espace chef de département -----
Route::middleware(['auth', 'verified', 'approved', 'role:chef_departement'])
    ->prefix('chef')->name('chef.')->group(function () {
        Route::get('/', [Chef\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/demandes', [Gestion\DemandeController::class, 'index'])->name('demandes');
        Route::post('/demandes/{reservation}/approuver',
            [Gestion\DemandeController::class, 'approuver'])->name('demandes.approuver');
        Route::post('/demandes/{reservation}/refuser',
            [Gestion\DemandeController::class, 'refuser'])->name('demandes.refuser');
        Route::get('/reservations', [Gestion\ReservationController::class, 'index'])
            ->name('reservations.index');
        Route::get('/reservations/export', [Gestion\ReservationController::class, 'exporter'])
            ->name('reservations.export');
        Route::delete('/reservations/{reservation}',
            [Gestion\ReservationController::class, 'annuler'])->name('reservations.annuler');
        Route::get('/classes', [Chef\ClasseController::class, 'index'])->name('classes');
        Route::get('/classes/export', [Chef\ClasseController::class, 'export'])->name('classes.export');
        Route::get('/inscriptions', [Gestion\InscriptionController::class, 'index'])
            ->name('inscriptions');
        Route::post('/inscriptions/{utilisateur}/approuver',
            [Gestion\InscriptionController::class, 'approuver'])->name('inscriptions.approuver');
        Route::post('/inscriptions/{utilisateur}/refuser',
            [Gestion\InscriptionController::class, 'refuser'])->name('inscriptions.refuser');
        Route::get('/statistiques', [Chef\StatistiqueController::class, 'index'])
            ->name('statistiques');
    });

// ----- Espace administration -----
Route::middleware(['auth', 'verified', 'approved', 'role:admin'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])
            ->name('dashboard');
        Route::resource('salles', Admin\SalleController::class)
            ->except(['show']);
        Route::resource('departements', Admin\DepartementController::class)
            ->except(['show']);
        Route::get('/utilisateurs/export', [Admin\UtilisateurController::class, 'export'])
            ->name('utilisateurs.export');
        Route::get('/planning/pdf', [Admin\ExportController::class, 'planningPdf'])
            ->name('planning.pdf');
        Route::resource('utilisateurs', Admin\UtilisateurController::class)
            ->except(['show']);
        Route::get('/demandes', [Gestion\DemandeController::class, 'index'])
            ->name('demandes');
        Route::post('/demandes/{reservation}/approuver',
            [Gestion\DemandeController::class, 'approuver'])
            ->name('demandes.approuver');
        Route::post('/demandes/{reservation}/refuser',
            [Gestion\DemandeController::class, 'refuser'])
            ->name('demandes.refuser');
        Route::get('/reservations', [Gestion\ReservationController::class, 'index'])
            ->name('reservations.index');
        Route::get('/reservations/export', [Gestion\ReservationController::class, 'exporter'])
            ->name('reservations.export');
        Route::delete('/reservations/{reservation}',
            [Gestion\ReservationController::class, 'annuler'])
            ->name('reservations.annuler');
        Route::get('/inscriptions', [Gestion\InscriptionController::class, 'index'])
            ->name('inscriptions');
        Route::post('/inscriptions/{utilisateur}/approuver',
            [Gestion\InscriptionController::class, 'approuver'])
            ->name('inscriptions.approuver');
        Route::post('/inscriptions/{utilisateur}/refuser',
            [Gestion\InscriptionController::class, 'refuser'])
            ->name('inscriptions.refuser');
        Route::get('/statistiques',
            [Admin\StatistiqueController::class, 'index'])
            ->name('statistiques');
    });

require __DIR__.'/auth.php';
