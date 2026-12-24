<?php

use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\BitacoraController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\CredencialController;
use App\Http\Controllers\EscaneoController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\ListadoController;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SchoolCycleController;
use App\Http\Controllers\TutorController;
use App\Models\Alumno;
use App\Models\Personal;
use App\Models\Tutor;
use Illuminate\Support\Facades\Route;

// Ruta de inicio
Route::get('/', function () {
    return redirect()->route('login');
});

// Ruta offline (PWA) - sin autenticación para mostrar cuando no hay conexión
Route::get('/offline', function () {
    return view('offline');
})->name('offline');

// Validación pública de credencial por QR (sin autenticación)
// URL: https://soycuauhtemoc.org/validar/{token}
Route::get('/validar/{token}', [CredencialController::class, 'validar'])->name('validar');

// Rutas de configuración (solo Administrador)
Route::middleware(['auth', 'role:Administrador'])->group(function () {
    Route::get('/configuracion', [ConfiguracionController::class, 'index'])->name('configuracion.index');
    Route::put('/configuracion', [ConfiguracionController::class, 'update'])->name('configuracion.update');
});

// Ruta de dashboard (Breeze)
Route::get('/dashboard', function () {
    $totalAlumnos = Alumno::count();
    $totalRegulares = Alumno::where('estatus', 'Regular')->count();
    $totalIrregulares = Alumno::where('estatus', 'Irregular')->count();
    $totalBajas = Alumno::where('estatus', 'Baja')->count();
    $totalTutores = Tutor::count();
    $totalPersonal = Personal::count();

    return view('dashboard', compact(
        'totalAlumnos',
        'totalRegulares',
        'totalIrregulares',
        'totalBajas',
        'totalTutores',
        'totalPersonal'
    ));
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

// Ruta para subir foto de alumno desde cámara (AJAX)
Route::post('/alumnos/{id}/foto', [AlumnoController::class, 'subirFoto'])->name('alumnos.subirFoto')->middleware('auth');

// Credenciales y constancias de alumnos
Route::get('/alumnos/{id}/credencial/pdf', [CredencialController::class, 'credencialAlumnoPrint'])->name('alumnos.credencial.pdf')->middleware('auth');
Route::get('/alumnos/{id}/constancia/pdf', [CredencialController::class, 'constanciaEstudiosAlumnoPrint'])->name('alumnos.constancia.pdf')->middleware('auth');

// Ruta para subir foto de personal desde cámara (AJAX)
Route::post('/personal/{id}/foto', [PersonalController::class, 'subirFoto'])->name('personal.subirFoto')->middleware('auth');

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
Route::get('/personal/buscar', [PersonalController::class, 'buscar'])->name('personal.buscar')->middleware('auth');
Route::get('/personal/{id}/print', [PersonalController::class, 'print'])->name('personal.print')->middleware('auth');

// Credenciales y constancias de personal
Route::get('/personal/{id}/credencial/pdf', [CredencialController::class, 'credencialPersonalPrint'])->name('personal.credencial.pdf')->middleware('auth');
Route::get('/personal/{id}/constancia/pdf', [CredencialController::class, 'constanciaLaboralPersonalPrint'])->name('personal.constancia.pdf')->middleware('auth');

Route::resource('personal', PersonalController::class)->middleware('auth');

// ==========================================
// RUTAS DE BITÁCORA
// ==========================================
Route::resource('bitacoras', BitacoraController::class)->middleware('auth');

// ==========================================
// RUTAS DE ESCÁNER QR (Fase 5)
// ==========================================
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/escaner', [EscaneoController::class, 'index'])->name('escaner');
    Route::post('/escaner/registrar', [EscaneoController::class, 'registrar'])->name('escaner.registrar');
    Route::get('/escaner/bitacora', [EscaneoController::class, 'bitacora'])->name('escaner.bitacora');
});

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
    Route::get('/evaluaciones', [EvaluationController::class, 'index'])
        ->name('evaluaciones.index')
        ->middleware('can:ver calificaciones');

    // Sábana de captura (matriz)
    Route::get('/evaluaciones/matriz', [EvaluationController::class, 'matrix'])
        ->name('evaluaciones.matrix')
        ->middleware('can:ver calificaciones');
    Route::post('/evaluaciones/matriz', [EvaluationController::class, 'storeMatrix'])
        ->name('evaluaciones.matrix.store')
        ->middleware(['can:crear calificaciones', 'can:editar calificaciones']);

    // Kardex del alumno
    Route::get('/evaluaciones/kardex/{alumno}', [EvaluationController::class, 'kardex'])
        ->name('evaluaciones.kardex')
        ->middleware('can:ver calificaciones');
    Route::get('/evaluaciones/kardex/{alumno}/pdf', [EvaluationController::class, 'kardexPdf'])
        ->name('evaluaciones.kardex.pdf')
        ->middleware('can:ver calificaciones');
});

// ==========================================
// RUTAS DE CICLOS ESCOLARES (Solo Administrador)
// ==========================================
Route::middleware(['auth', 'role:Administrador'])->prefix('ciclos-escolares')->name('ciclos-escolares.')->group(function () {
    Route::get('/', [SchoolCycleController::class, 'index'])->name('index');
    Route::get('/crear', [SchoolCycleController::class, 'create'])->name('create');
    Route::post('/', [SchoolCycleController::class, 'store'])->name('store');
    Route::get('/{ciclo}/editar', [SchoolCycleController::class, 'edit'])->name('edit');
    Route::put('/{ciclo}', [SchoolCycleController::class, 'update'])->name('update');
    Route::delete('/{ciclo}', [SchoolCycleController::class, 'destroy'])->name('destroy');
    Route::put('/{ciclo}/activar', [SchoolCycleController::class, 'activar'])->name('activar');
});

// ==========================================
// RUTAS DE AUTENTICACIÓN (BREEZE)
// ==========================================
require __DIR__.'/auth.php';
