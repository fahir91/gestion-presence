<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PresenceController;

// ===============================
// Page d'accueil
// ===============================
Route::get('/', function () {
    return view('welcome');
});

// ===============================
// Dashboard global (redirige selon rôle)
// ===============================
Route::middleware('auth')->get('/dashboard', function () {

    $user = Auth::user();

    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'enseignant' => redirect()->route('enseignant.dashboard'),
        'etudiant' => redirect()->route('etudiant.dashboard'),
        default => redirect('/'),
    };
})->name('dashboard');


// ===============================
// Routes protégées
// ===============================
Route::middleware('auth')->group(function () {

    // ================= PROFILE =================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // ==================================================
    // ======================= ADMIN =====================
    // ==================================================
    Route::middleware('isadmin')->prefix('admin')->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // ===== Classes =====
        Route::resource('classes', ClasseController::class);

        // ===== Matières =====
        Route::resource('matieres', MatiereController::class);

        // ===== Étudiants =====
        Route::get('etudiants', [UserController::class, 'indexEtudiants'])->name('etudiants.index');

        // ===== Enseignants =====
        Route::get('enseignants', [UserController::class, 'indexEnseignants'])->name('enseignants.index');

        // ===== Création utilisateur =====
        Route::get('users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('users/store', [UserController::class, 'store'])->name('users.store');
        Route::delete('users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

        // ===== Suppression =====

    });


    // ==================================================
    // ==================== ENSEIGNANT ==================
    // ==================================================
    // Pour les enseignants seulement
    Route::middleware('isenseignant')->prefix('enseignant')->group(function () {
        Route::get('/dashboard', function () {
            return view('enseignant.dashboard');
        })->name('enseignant.dashboard');

        Route::get('/mes-matieres', [MatiereController::class, 'mesMatieres'])
            ->name('mes.matieres');

        // Remplace le resource par des routes séparées
        Route::get('presences', [PresenceController::class, 'index'])->name('enseignant.presences.index');
        Route::get('presences/create/{matiere_id}', [PresenceController::class, 'create'])->name('enseignant.presences.create');
        Route::post('presences', [PresenceController::class, 'store'])->name('enseignant.presences.store');
    });


    // ==================================================
    // ===================== ETUDIANT ===================
    // ==================================================
    Route::middleware('isetudiant')->group(function () {

        Route::get('/etudiant/dashboard', function () {
            return view('etudiant.dashboard');
        })->name('etudiant.dashboard');

        Route::get('mes-presences', [PresenceController::class, 'mesPresences'])
            ->name('presences.moi');
    });
});

require __DIR__ . '/auth.php';
