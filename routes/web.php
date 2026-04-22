<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RecepcionController;
use App\Http\Controllers\BodegaController;
use App\Http\Controllers\GrupoTrabajoController;
use App\Http\Controllers\ActaMrvController;
use App\Http\Controllers\ComputoMunicipalController;
use App\Http\Controllers\ConstanciaController;
use App\Http\Controllers\Admin\UsuarioController;

// Ruta pública
Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {

    // Dashboard general — todos los roles autenticados
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ─── ADMINISTRACIÓN ───────────────────────────────────────────
    Route::middleware(['role:administrador'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::resource('usuarios', UsuarioController::class);
        });

    // ─── RECEPCIÓN DE PAQUETES ────────────────────────────────────
    Route::middleware(['role:administrador|presidencia_cce|secretaria_cce|consejeria_gt|auxiliar_captura'])
        ->prefix('recepcion')
        ->name('recepcion.')
        ->group(function () {
            Route::get('/',                  [RecepcionController::class, 'index'])->name('index');
            Route::get('/crear',             [RecepcionController::class, 'create'])->name('create');
            Route::post('/',                 [RecepcionController::class, 'store'])->name('store');
            Route::get('/{paquete}',         [RecepcionController::class, 'show'])->name('show');
            Route::patch('/{paquete}/alteracion', [RecepcionController::class, 'marcarAlteracion'])->name('alteracion');
        });

    // ─── BODEGA ───────────────────────────────────────────────────
    Route::middleware(['role:administrador|auxiliar_bodega|consejeria_gt'])
        ->prefix('bodega')
        ->name('bodega.')
        ->group(function () {
            Route::get('/',                          [BodegaController::class, 'index'])->name('index');
            Route::post('/entrada/{paquete}',        [BodegaController::class, 'registrarEntrada'])->name('entrada');
            Route::post('/salida-gt/{paquete}',      [BodegaController::class, 'registrarSalidaGt'])->name('salida_gt');
            Route::post('/retorno/{paquete}',        [BodegaController::class, 'registrarRetorno'])->name('retorno');
        });

    // ─── GRUPOS DE TRABAJO / ESCRUTINIO ──────────────────────────
    Route::middleware(['role:administrador|presidencia_cce|secretaria_cce|consejeria_gt|auxiliar_captura'])
        ->prefix('grupos-trabajo')
        ->name('gt.')
        ->group(function () {
            Route::get('/',                              [GrupoTrabajoController::class, 'index'])->name('index');
            Route::get('/{grupoTrabajo}',                [GrupoTrabajoController::class, 'show'])->name('show');
            Route::get('/{grupoTrabajo}/escrutinio',     [GrupoTrabajoController::class, 'escrutinio'])->name('escrutinio');
            Route::post('/{grupoTrabajo}/cerrar',        [GrupoTrabajoController::class, 'cerrar'])->name('cerrar');
        });

    // ─── ACTAS MRV ────────────────────────────────────────────────
    Route::middleware(['role:administrador|consejeria_gt|auxiliar_captura'])
        ->prefix('actas')
        ->name('actas.')
        ->group(function () {
            Route::get('/',                      [ActaMrvController::class, 'index'])->name('index');
            Route::get('/crear/{paquete}',       [ActaMrvController::class, 'create'])->name('create');
            Route::post('/{paquete}',            [ActaMrvController::class, 'store'])->name('store');
            Route::get('/{actaMrv}',             [ActaMrvController::class, 'show'])->name('show');
            Route::get('/{actaMrv}/editar',      [ActaMrvController::class, 'edit'])->name('edit');
            Route::patch('/{actaMrv}',           [ActaMrvController::class, 'update'])->name('update');
        });

    // ─── CÓMPUTO MUNICIPAL ────────────────────────────────────────
    Route::middleware(['role:administrador|presidencia_cce|secretaria_cce'])
        ->prefix('computo')
        ->name('computo.')
        ->group(function () {
            Route::get('/',                          [ComputoMunicipalController::class, 'index'])->name('index');
            Route::get('/{municipio}',               [ComputoMunicipalController::class, 'show'])->name('show');
            Route::post('/{municipio}/calcular',     [ComputoMunicipalController::class, 'calcular'])->name('calcular');
            Route::post('/{municipio}/verificar',    [ComputoMunicipalController::class, 'verificar'])->name('verificar');
            Route::post('/{municipio}/cerrar',       [ComputoMunicipalController::class, 'cerrar'])->name('cerrar');
        });

    // ─── CONSTANCIAS ──────────────────────────────────────────────
    Route::middleware(['role:administrador|presidencia_cce|secretaria_cce'])
        ->prefix('constancias')
        ->name('constancias.')
        ->group(function () {
            Route::get('/',                      [ConstanciaController::class, 'index'])->name('index');
            Route::post('/{municipio}/generar',  [ConstanciaController::class, 'generar'])->name('generar');
            Route::get('/{constancia}/pdf',      [ConstanciaController::class, 'pdf'])->name('pdf');
            Route::post('/{constancia}/remitir', [ConstanciaController::class, 'remitir'])->name('remitir');
        });
});

require __DIR__.'/auth.php';