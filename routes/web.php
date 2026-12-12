<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlatController;

// Login page is the first page
Route::get('/', [AuthController::class, 'show'])->name('login');

// Login
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:10,1');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Personnel and Administrateur
Route::middleware(['auth', 'bo'])->group(function () {

    Route::get('/menu', [PlatController::class, 'index'])
        ->name('menu.index');

    Route::patch('/admin/plats/{plat}/disponibilite', [PlatController::class, 'toggle'])
        ->name('plats.toggle');
});

// Administrateur only
Route::prefix('admin/plats')
    ->middleware(['auth', 'bo:admin'])
    ->group(function () {

        Route::post('/', [PlatController::class, 'store'])
            ->name('plats.store');

        Route::put('/{plat}', [PlatController::class, 'update'])
            ->name('plats.update');

        Route::delete('/{plat}', [PlatController::class, 'destroy'])
            ->name('plats.destroy');
        Route::get('/{plat}/edit', [PlatController::class, 'edit'])
            ->name('plats.edit');
    });

require __DIR__.'/settings.php';