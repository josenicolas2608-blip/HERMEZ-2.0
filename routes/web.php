<?php

use App\Http\Controllers\LineaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\vehiculoController;
use App\Http\Controllers\MapaController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ChoferVehiculoController;
use App\Http\Controllers\VehiculoEstadoController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/mapa', [MapaController::class, 'index'])->name('mapa.index');

Route::get('/login', function () {
    return view('login');
});

Route::get('/reportes', function () {
    return view('reportes');
})->middleware('auth');
Route::post('/reportes/{id}/validar', [ReporteController::class, 'validar'])
     ->name('reportes.validar');
Route::post('/reportes/{id}/validar', [ReporteController::class, 'validar'])->name('reportes.validar');

Route::get('/usuarios', function () {
    return view('usuarios');
})->middleware('auth');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/create', [UserController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');
    Route::get('/usuarios/{user}/edit', [UserController::class, 'edit'])->name('usuarios.edit');
    Route::put('/usuarios/{user}', [UserController::class, 'update'])->name('usuarios.update');
    Route::delete('/usuarios/{user}', [UserController::class, 'destroy'])->name('usuarios.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/vehiculos', [VehiculoController::class, 'index'])->name('vehiculos.index');
    Route::get('/vehiculos/create', [VehiculoController::class, 'create'])->name('vehiculos.create');
    Route::post('/vehiculos', [VehiculoController::class, 'store'])->name('vehiculos.store');
    Route::get('/vehiculos/{vehiculo}/edit', [VehiculoController::class, 'edit'])->name('vehiculos.edit');
    Route::put('/vehiculos/{vehiculo}', [VehiculoController::class, 'update'])->name('vehiculos.update');
    Route::delete('/vehiculos/{vehiculo}', [VehiculoController::class, 'destroy'])->name('vehiculos.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/reportes/ver/{id}', [ReporteController::class, 'ver'])->name('reportes.ver');
    Route::get('reportes', [ReporteController::class, 'index'])->name('reportes.index'); // solo admin
    Route::post('reportes', [ReporteController::class, 'store'])->name('reportes.store'); // usuarios y choferes
    Route::get('reportes/{id}', [ReporteController::class, 'show'])->name('reportes.show'); // solo admin
    Route::delete('reportes/{id}', [ReporteController::class, 'destroy'])->name('reportes.destroy'); // solo admin
});

Route::middleware(['auth'])->group(function () {
    Route::resource('chofervehiculo', ChoferVehiculoController::class);
});

Route::middleware('auth')->group(function () {
    // Formulario para registrar estado
    Route::get('vehiculo-estados/create', [VehiculoEstadoController::class, 'create'])
        ->name('vehiculo_estados.create');

    // Guardar estado
    Route::post('vehiculo-estados', [VehiculoEstadoController::class, 'store'])
        ->name('vehiculo_estados.store');

    // Listar todos los estados (opcional, para admin)
    Route::get('vehiculo-estados', [VehiculoEstadoController::class, 'index'])
        ->name('vehiculo_estados.index');
});


Route::resource('lineas', LineaController::class);
Route::get('/lineas/{linea}/ver', [LineaController::class, 'ver'])->name('lineas.ver');
Route::get('lineas/saturacion', [LineaController::class, 'calcularSaturacion'])
    ->name('lineas.saturacion');
