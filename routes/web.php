<?php

use App\Http\Controllers\AutenticacionController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\JugadorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartidoController;
use App\Http\Controllers\EstadisticaController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\HistorialEquiposController;

Route::get('/', function () {
    return redirect()->route('inicio');
});

// Páginas solo para visitantes que NO han iniciado sesión
Route::middleware('guest')->group(function () {
    Route::get('/registro', [AutenticacionController::class, 'mostrarRegistro'])->name('registro');
    Route::post('/registro', [AutenticacionController::class, 'registrar']);

    Route::get('/ingresar', [AutenticacionController::class, 'mostrarIngreso'])->name('login');
    Route::post('/ingresar', [AutenticacionController::class, 'ingresar']);
});

// Páginas solo para usuarios que SÍ iniciaron sesión
Route::middleware('auth')->group(function () {
    Route::get('/inicio', [EstadisticaController::class, 'inicio'])->name('inicio');

    // Historial de enfrentamientos entre dos equipos
Route::get('/historial-equipos', [HistorialEquiposController::class, 'index'])
    ->name('historial.index');

        // Perfil de usuario
    Route::get('/perfil', [PerfilController::class, 'index'])
        ->name('perfil.index');

    Route::put('/perfil/nombre', [PerfilController::class, 'actualizarNombre'])
        ->name('perfil.nombre');

    Route::put('/perfil/contrasena', [PerfilController::class, 'actualizarContrasena'])
        ->name('perfil.contrasena');

    Route::post('/salir', [AutenticacionController::class, 'salir'])->name('salir');

    Route::post('/salir', [AutenticacionController::class, 'salir'])->name('salir');
    // Equipos favoritos
    Route::post('/equipos/{equipo}/favorito', [EquipoController::class, 'alternarFavorito'])
    ->name('equipos.favorito');

    Route::resource('equipos', EquipoController::class)->except('show');
        Route::get('/equipos/{equipo}', [EquipoController::class, 'show'])->name('equipos.show')->whereNumber('equipo');

    // Jugadores: se escriben a mano porque se crean dentro de un equipo
    Route::get('/jugadores', [JugadorController::class, 'index'])->name('jugadores.index');
    Route::get('/equipos/{equipo}/jugadores/crear', [JugadorController::class, 'create'])->name('jugadores.create');
    Route::post('/equipos/{equipo}/jugadores', [JugadorController::class, 'store'])->name('jugadores.store');
    Route::get('/jugadores/{jugador}/editar', [JugadorController::class, 'edit'])->name('jugadores.edit');
    Route::put('/jugadores/{jugador}', [JugadorController::class, 'update'])->name('jugadores.update');
    Route::delete('/jugadores/{jugador}', [JugadorController::class, 'destroy'])->name('jugadores.destroy');
    Route::resource('partidos', PartidoController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    Route::resource('partidos', PartidoController::class)->except('show');
    Route::get('/estadisticas', [EstadisticaController::class, 'index'])->name('estadisticas.index');
    Route::get('/estadisticas/exportar-csv', [EstadisticaController::class, 'exportarCSV'])
    ->name('estadisticas.exportar');
});

