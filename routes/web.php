<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ElementoController;
use App\Http\Controllers\ElementoReferenciaController;
use App\Http\Controllers\ParcelaController;
use App\Http\Controllers\BitacoraController;
use App\Http\Controllers\RevisionParcelaController;
use App\Http\Controllers\ParcelaElementoController;
use App\Http\Controllers\AnalisisElementoController;
use App\Http\Controllers\RecomendacionAplicacionController;
use App\Http\Controllers\InicioController;

/*
|--------------------------------------------------------------------------
| Rutas Públicas
|--------------------------------------------------------------------------
*/
Route::get('login', [AuthController::class, 'loginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Rutas Protegidas (General para todos los usuarios logueados)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // El Dashboard es común para ambos
// Cambia 'inicio' por 'dashboard'
    Route::get('/', [InicioController::class, 'index'])->name('inicio');
    /* ZONA DE GESTIÓN (Acceso para Clientes y Admins)
       Aquí van las tablas que mencionaste: Nutrientes, Muestreos, Análisis y Recomendaciones
    */
    Route::resource('elementos', ElementoController::class);
    Route::resource('referencias', ElementoReferenciaController::class)->parameters(['referencias' => 'elementoReferencia']);
    Route::resource('muestreos', ParcelaElementoController::class);

    Route::resource('analisis', AnalisisElementoController::class)
        ->parameters(['analisis' => 'id'])
        ->only(['index', 'show', 'destroy']);

    Route::resource('recomendaciones', RecomendacionAplicacionController::class)->only(['index']);


    /*
       ZONA ADMINISTRATIVA (Solo acceso para el Administrador)
       Si un "Cliente" intenta entrar aquí, el Middleware 'admin' lo rebotará.
    */
    Route::middleware('admin')->group(function () {

        // Gestión de Usuarios
        Route::resource('usuarios', UsuarioController::class);

        // Unidades de Producción
        Route::resource('parcelas', ParcelaController::class);
        Route::resource('revisiones', RevisionParcelaController::class);

        // Bitácora del sistema
        Route::resource('bitacora', BitacoraController::class)->only(['index']);

    });

});
