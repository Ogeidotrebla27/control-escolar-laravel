<?php

use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\BitacoraController;
use App\Http\Controllers\ListadoController;
use App\Http\Controllers\EvaluationController;
use Illuminate\Support\Facades\Route;

// Ruta de inicio
Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas de configuración (solo Administrador)
Route::middleware(['auth', 'role:Administrador'])->group(function () {
    Route::get('/configuracion', [ConfiguracionController::class, 'index'])->name('configuracion.index');
    Route::put('/configuracion', [ConfiguracionController::class, 'update'])->name('configuracion.update');
});

// Ruta de dashboard (Breeze)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Ruta de perfil (Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==========================================
// RUTAS DE ALUMNOS
// ==========================================
// 🔥 Las rutas específicas SIEMPRE van antes del resource
Route::get('/alumnos/test', function () {
    return view('alumnos.test');
})->middleware('auth');

Route::get('/alumnos/buscar', [AlumnoController::class, 'buscar'])->name('alumnos.buscar')->middleware('auth');
Route::get('/alumnos/buscar-tutores', [AlumnoController::class, 'buscarTutores'])->name('alumnos.buscarTutores')->middleware('auth');
Route::get('/alumnos/{id}/print', [AlumnoController::class, 'print'])->name('alumnos.print')->middleware('auth');
Route::get('/alumnos/{id}/comprobante', [AlumnoController::class, 'comprobante'])->name('alumnos.comprobante')->middleware('auth');
Route::get('/alumnos/{id}/comprobante/pdf', [AlumnoController::class, 'comprobantePdf'])->name('alumnos.comprobante.pdf')->middleware('auth');

// Baja directa
Route::get('/alumnos/{id}/baja', [AlumnoController::class, 'bajaDirecta'])->name('alumnos.baja')->middleware('auth');
Route::post('/alumnos/{id}/baja', [AlumnoController::class, 'ejecutarBaja'])->name('alumnos.baja.ejecutar')->middleware('auth');

// Comprobante de baja (2 copias)
Route::get('/alumnos/{id}/comprobante-baja', [AlumnoController::class, 'comprobanteBaja'])->name('alumnos.comprobante.baja')->middleware('auth');
Route::get('/alumnos/{id}/comprobante-baja/pdf', [AlumnoController::class, 'comprobanteBajaPdf'])->name('alumnos.comprobante.baja.pdf')->middleware('auth');

// Reactivación (dar de alta)
Route::post('/alumnos/{id}/reactivar', [AlumnoController::class, 'reactivar'])->name('alumnos.reactivar')->middleware('auth');

// Ahora sí, el resource
Route::resource('alumnos', AlumnoController::class)->middleware('auth');

// ==========================================
// RUTAS DE TUTORES
// ==========================================
Route::get('/tutores/buscar', [TutorController::class, 'buscar'])->name('tutores.buscar')->middleware('auth');
Route::resource('tutores', TutorController::class)->middleware('auth');

// ==========================================
// RUTAS DE PERSONAL
// ==========================================
Route::get('/personal/buscar', [\App\Http\Controllers\PersonalController::class, 'buscar'])->name('personal.buscar')->middleware('auth');
Route::resource('personal', \App\Http\Controllers\PersonalController::class)->middleware('auth');

// ==========================================
// RUTAS DE BITÁCORA
// ==========================================
Route::resource('bitacoras', BitacoraController::class)->middleware('auth');

// ==========================================
// RUTAS DE LISTADOS
// ==========================================
Route::get('/listados', [ListadoController::class, 'index'])->name('listados.index')->middleware('auth');
Route::get('/listados/pdf', [ListadoController::class, 'pdf'])->name('listados.pdf')->middleware('auth');
Route::get('/listados/excel', [ListadoController::class, 'excel'])->name('listados.excel')->middleware('auth');
Route::get('/listados/print', [ListadoController::class, 'print'])->name('listados.print')->middleware('auth');
Route::get('/listados/tutores', [ListadoController::class, 'tutoresIndex'])->name('listados.tutores.index')->middleware('auth');
Route::get('/listados/tutores/print', [ListadoController::class, 'tutoresPrint'])->name('listados.tutores.print')->middleware('auth');
Route::get('/listados/tutores/general', [ListadoController::class, 'tutoresGeneral'])->name('listados.tutores.general')->middleware('auth');

// ==========================================
// RUTAS DE EVALUACIONES Y CALIFICACIONES (NEM)
// ==========================================
Route::middleware('auth')->group(function () {
    // Dashboard / Índice
    Route::get('/evaluaciones', [EvaluationController::class, 'index'])->name('evaluaciones.index');

    // Sábana de captura (matriz)
    Route::get('/evaluaciones/matriz', [EvaluationController::class, 'matrix'])->name('evaluaciones.matrix');
    Route::post('/evaluaciones/matriz', [EvaluationController::class, 'storeMatrix'])->name('evaluaciones.matrix.store');

    // Kardex del alumno
    Route::get('/evaluaciones/kardex/{alumno}', [EvaluationController::class, 'kardex'])->name('evaluaciones.kardex');
    Route::get('/evaluaciones/kardex/{alumno}/pdf', [EvaluationController::class, 'kardexPdf'])->name('evaluaciones.kardex.pdf');
});

// ==========================================
// RUTAS DE AUTENTICACIÓN (BREEZE)
// ==========================================
require __DIR__.'/auth.php';