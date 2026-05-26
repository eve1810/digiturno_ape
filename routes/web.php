<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BienvenidaController;
use App\Http\Controllers\TurnoController;
use App\Http\Controllers\Asesor\AuthController as AsesorAuth;
use App\Http\Controllers\Asesor\PanelController as AsesorPanel;
use App\Http\Controllers\Coordinador\AuthController as CoordinadorAuth;
use App\Http\Controllers\Coordinador\PanelController as CoordinadorPanel;
use App\Http\Controllers\Coordinador\EstadisticasController as CoordinadorStats;
use App\Http\Controllers\Coordinador\ModulosController as CoordinadorModulos;

// Pantalla de inicio (bienvenida pura con botón Iniciar)
Route::get('/', [BienvenidaController::class, 'inicio'])->name('inicio');

// CU-01: Selección de tipo de atención
Route::get('/seleccionar-atencion', [BienvenidaController::class, 'index'])->name('bienvenida');
Route::post('/seleccionar-atencion', [BienvenidaController::class, 'seleccionar'])->name('bienvenida.seleccionar');

// CU-02: Datos del usuario y generación de turno
Route::get('/datos-turno', [TurnoController::class, 'datos'])->name('turno.datos');
Route::post('/registrar-turno', [TurnoController::class, 'registrar'])->name('turno.registrar');
Route::get('/turno/{id}/confirmacion', [TurnoController::class, 'confirmacion'])->name('turno.confirmacion');

// Pantalla pública de turnos (TV)
Route::get('/pantalla-turnos',      [TurnoController::class, 'pantallaTurnos'])->name('pantalla.turnos');
Route::get('/pantalla-turnos/data', [TurnoController::class, 'pantallaTurnosData'])->name('pantalla.turnos.data');

// ── Módulo Asesor ──────────────────────────────────────────────
Route::prefix('asesor')->name('asesor.')->group(function () {
    Route::get('/login',  [AsesorAuth::class, 'showLogin'])->name('login');
    Route::post('/login', [AsesorAuth::class, 'login'])->name('login.post');

    Route::middleware('asesor.auth')->group(function () {
        Route::get('/panel',   [AsesorPanel::class, 'index'])->name('panel');
        Route::post('/logout', [AsesorAuth::class,  'logout'])->name('logout');

        // Gestión de turnos
        Route::post('/turno/aceptar',              [AsesorPanel::class, 'aceptarTurno'])->name('turno.aceptar');
        Route::post('/turno/{id}/iniciar',         [AsesorPanel::class, 'iniciarAtencion'])->name('turno.iniciar');
        Route::post('/turno/{id}/finalizar',       [AsesorPanel::class, 'finalizarAtencion'])->name('turno.finalizar');
        Route::post('/turno/{id}/no-presentado',   [AsesorPanel::class, 'noPresentado'])->name('turno.no-presentado');

        // Pausas
        Route::post('/pausar',   [AsesorPanel::class, 'pausar'])->name('pausar');
        Route::post('/reanudar', [AsesorPanel::class, 'reanudar'])->name('reanudar');
    });
});

// ── Módulo Coordinador ─────────────────────────────────────────
Route::prefix('coordinador')->name('coordinador.')->group(function () {
    Route::get('/login',    [CoordinadorAuth::class, 'showLogin'])->name('login');
    Route::post('/login',   [CoordinadorAuth::class, 'login'])->name('login.post');
    Route::get('/registro', [CoordinadorAuth::class, 'showRegistro'])->name('registro');
    Route::post('/registro',[CoordinadorAuth::class, 'registro'])->name('registro.post');

    Route::middleware('coordinador.auth')->group(function () {
        Route::get('/panel',           [CoordinadorPanel::class, 'index'])->name('panel');
        Route::get('/panel/data',      [CoordinadorPanel::class, 'data'])->name('panel.data');

        // Gestión de Asesores
        Route::get('/asesores',        [CoordinadorPanel::class, 'asesores'])->name('asesores');
        Route::post('/asesores',       [CoordinadorPanel::class, 'storeAsesor'])->name('asesores.store');
        Route::post('/asesores/{id}',  [CoordinadorPanel::class, 'updateAsesor'])->name('asesores.update');
        Route::post('/asesores/{id}/eliminar', [CoordinadorPanel::class, 'destroyAsesor'])->name('asesores.destroy');

        Route::get('/estadisticas',         [CoordinadorStats::class, 'index'])->name('estadisticas');
        Route::get('/estadisticas/data',    [CoordinadorStats::class, 'data'])->name('estadisticas.data');
        Route::get('/estadisticas/reporte', [CoordinadorStats::class, 'reporte'])->name('estadisticas.reporte');

        Route::get('/modulos',              [CoordinadorModulos::class, 'index'])->name('modulos');
        Route::post('/modulos',             [CoordinadorModulos::class, 'guardar'])->name('modulos.guardar');
        Route::post('/logout',         [CoordinadorAuth::class,  'logout'])->name('logout');
    });
});
