<?php

use App\Http\Controllers\ElementController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\StatsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    // Tras iniciar sesión, el destino es el editor de la página.
    return redirect()->route('elements.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    // Antes del resource: si no, `reorder` chocaría con /elements/{element}.
    Route::patch('/elements/reorder', [ElementController::class, 'reorder'])->name('elements.reorder');
    Route::resource('elements', ElementController::class)
        ->only(['index', 'store', 'update', 'destroy']);
    Route::get('/stats', [StatsController::class, 'index'])->name('stats');
});

Route::get('/e/{element}', RedirectController::class)
    ->whereNumber('element')
    ->middleware('throttle:60,1')
    ->name('element.click');

require __DIR__.'/auth.php';

// Medios públicos (avatars/backgrounds en MinIO) servidos por la app:
// MinIO permanece en la red interna sin puertos publicados.
Route::get('/media/{disk}/{path}', MediaController::class)
    ->where(['disk' => '[a-z]+', 'path' => '.*'])
    ->name('media.show');

// La landing pública va siempre al final.
Route::get('/{slug}', [PublicPageController::class, 'show'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->middleware('resolvePublicProfile')
    ->name('public.page');
