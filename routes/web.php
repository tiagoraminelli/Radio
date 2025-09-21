<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PosteoController;
use App\Http\Controllers\DashboardController; // Asegúrate de importar tu controlador
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rutas de Posteos con vistas
    // Rutas de Posteo con vistas (SINGULAR)
    Route::get('/posteo', [PosteoController::class, 'index'])->name('posteo.index');
    Route::get('/posteo/create', [PosteoController::class, 'create'])->name('posteo.create');
    Route::post('/posteo', [PosteoController::class, 'store'])->name('posteo.store');
    Route::get('/posteo/{id}', [PosteoController::class, 'show'])->name('posteo.show');
    Route::get('/posteo/{posteo}/edit', [PosteoController::class, 'edit'])->name('posteo.edit');
    Route::put('/posteo/{posteo}', [PosteoController::class, 'update'])->name('posteo.update');
    Route::delete('/posteo/{posteo}', [PosteoController::class, 'destroy'])->name('posteo.destroy');

    Route::get('/test', function () {
        return 'Test funciona!';
    });

    /*
    GET     /posteos           -> index
    GET     /posteos/create    -> create
    POST    /posteos           -> store
    GET     /posteos/{id}      -> show
    GET     /posteos/{id}/edit -> edit
    PUT     /posteos/{id}      -> update
    DELETE  /posteos/{id}      -> destroy
    */
});

require __DIR__ . '/auth.php';
