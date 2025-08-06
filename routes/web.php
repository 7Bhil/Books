<?php
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LivreController;
use App\Models\livres;
use Inertia\Inertia;
use App\Models\User;


Route::get('/welcome', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/', function () {
    $livres = livres::orderBy('id', 'desc')->get();
    return Inertia::render('Dashboard', [
        'livres' => $livres,
    ]);
})->middleware(['auth', 'verified'])
   ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/register', function () {
    return Inertia::render('Register');
});

Route::get('/Add', function () {
    return Inertia::render('Add', [
        'user' => auth()->user(),
    ]);
})->middleware(['auth', 'verified'])
  ->name('add');

Route::get('/MesLivres', [LivreController::class, 'MesLivres'])
        ->middleware(['auth', 'verified'])
        ->name('MesLivres');

Route::post('/livres', [LivreController::class, 'store'])
    ->name('livres')
    ->middleware('verified');

// ✅ Route pour afficher la page de résultats (accès direct)
Route::get('/Result', function () {
    $livres = livres::orderBy('id', 'desc')->get();
    return Inertia::render('Result', [
        'livres' => $livres,
        'searchTerm' => '', // Pas de recherche spécifique
    ]);
})
->name('Result')
->middleware('verified');

// ✅ Route pour traiter la recherche et afficher les résultats
Route::post('/Result', [LivreController::class, 'search'])
    ->name('Result.search')
    ->middleware('verified');

Route::get('/Title', [LivreController::class, 'title'])->name('Title');
Route::get('/Auteur', [LivreController::class, 'auteur'])->name('Auteur');

Route::post('/reaction', [LivreController::class, 'action']);

Route::post('/livres/destroy', [LivreController::class, 'destroy'])->name('livres.destroy');
Route::get('/livres/{id}', [LivreController::class, 'show'])->name('Book');
require __DIR__.'/auth.php';