<?php

use Illuminate\Support\Facades\Route;

// Controladores de nuestro sistema
use App\Http\Controllers\AulaController;
use App\Http\Controllers\DocenteController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\DisponibilidadController;
use App\Http\Controllers\MuebleController;
use App\Http\Controllers\CortinaController;
use App\Http\Controllers\FocoController;
use App\Http\Controllers\AireAcondicionadoController;
use App\Http\Controllers\HistorialFocoController;
use App\Http\Controllers\HistorialUsoAireAcondicionadoController;

// Controlador de Perfil (de Breeze)
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Ruta pública (Login/Registro)
Route::get('/', function () {
    return view('welcome');
});

// --- RUTAS PRIVADAS (Requieren Iniciar Sesión) ---
Route::middleware(['auth', 'verified'])->group(function () {
    
    // El Dashboard (página de inicio)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Las rutas del Perfil de Usuario (de Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Todas las rutas de nuestro sistema (CRUDs)
    Route::resource('aulas', AulaController::class);
    Route::resource('docentes', DocenteController::class);
    Route::resource('materias', MateriaController::class);
    Route::resource('horarios', HorarioController::class);
    Route::resource('reservas', ReservaController::class);
    Route::resource('disponibilidades', DisponibilidadController::class);
    Route::resource('muebles', MuebleController::class);
    Route::resource('cortinas', CortinaController::class);
    Route::resource('focos', FocoController::class);
    Route::resource('aires', AireAcondicionadoController::class);
    Route::resource('historial-focos', HistorialFocoController::class);
    Route::resource('historial-aires', HistorialUsoAireAcondicionadoController::class);
});

// Esto carga las rutas de /login, /register, etc. que Breeze necesita
require __DIR__.'/auth.php';