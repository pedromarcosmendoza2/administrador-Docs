<?php

use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\ArchivoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// Ruta raíz dinámica según autenticación
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('documentos.index'); // Usuario logueado -> listado de documentos
    }
    return redirect()->route('login'); // No logueado -> login
});

Route::middleware(['auth'])->group(function () {

    // CRUD principal de documentos
    Route::resource('documentos', DocumentoController::class)->except(['edit', 'update', 'destroy']);

    // Turnar documento
    Route::post('/documentos/{documento}/turnar', [DocumentoController::class, 'turnar'])->name('documentos.turnar');

    // Marcar documento como atendido
    Route::post('/documentos/{documento}/atender', [DocumentoController::class, 'atender'])->name('documentos.atender');

    // Subir archivos (ahora usando ArchivoController)
    Route::post('/documentos/{documento}/archivo', [ArchivoController::class, 'store'])->name('documentos.archivo.store');

    // Descargar archivos
    Route::get('/documentos/archivo/{archivo}', [ArchivoController::class, 'descargar'])->name('documentos.archivo.descargar');

    Route::delete('/documentos/{id}', [DocumentoController::class, 'destroy'])->name('documentos.destroy');

    Route::resource('users', UserController::class)->middleware('auth');

    Route::post('documentos/{documento}/reasignar', [DocumentoController::class, 'reasignar'])->name('documentos.reasignar');

    Route::get('documentos/mis-documentos', [DocumentoController::class, 'misDocumentos'])->name('documentos.misDocumentos');

    Route::get('/documentos/{documento}/reasignar',[DocumentoController::class, 'formReasignar'])->name('documentos.reasignar.form');



});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
