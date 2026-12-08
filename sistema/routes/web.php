<?php

use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\CalificacionController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\EnsureActiveUser;
use App\Http\Middleware\EnsureTwoFactorEnabled;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\CicloEscolarController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InscripcionController;

// Configuración inicial del 2FA
Route::middleware([
    'auth',
    EnsureActiveUser::class,
    'password.confirm',
])->group(function () {

    Route::get('/configurar-2fa', function () {
        return view('auth.two-factor-setup');
    })->name('two-factor.setup');

});

// Rutas protegidas
Route::middleware([
    'auth',
    EnsureActiveUser::class,
    EnsureTwoFactorEnabled::class,
])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
        ->name('home');

    // Rutas de Calificaciones y Seguimiento (SCRUM-19 + Mejoras PDF)
    Route::get('/calificaciones', [CalificacionController::class, 'index'])
        ->middleware(RoleMiddleware::class.':administrador,docente')
        ->name('calificaciones');

    Route::post('/calificaciones', [CalificacionController::class, 'store'])
        ->middleware(RoleMiddleware::class.':administrador,docente')
        ->name('calificaciones.store');

    Route::post('/calificaciones/inscribir', [
    CalificacionController::class, 'inscribirRapido'
    ])
    ->middleware(RoleMiddleware::class.':administrador')
    ->name('calificaciones.inscribir');

    // Rutas CRUD Alumnos con subida de archivos (SCRUM-22)
    Route::get('/alumnos', [AlumnoController::class, 'index'])
        ->middleware(RoleMiddleware::class.':administrador,secretaria')
        ->name('alumnos');

    Route::post('/alumnos', [AlumnoController::class, 'store'])
        ->middleware(RoleMiddleware::class.':administrador,secretaria')
        ->name('alumnos.store');

    Route::get('/alumnos/{alumno}/editar', [AlumnoController::class, 'edit'])
        ->middleware(RoleMiddleware::class.':administrador,secretaria')
        ->name('alumnos.edit');

    Route::put('/alumnos/{alumno}', [AlumnoController::class, 'update'])
        ->middleware(RoleMiddleware::class.':administrador,secretaria')
        ->name('alumnos.update');

    Route::patch('/alumnos/{alumno}/baja', [AlumnoController::class, 'bajaLogica'])
        ->middleware(RoleMiddleware::class.':administrador,secretaria')
        ->name('alumnos.baja');

    Route::view('/docentes', 'docentes')
        ->middleware(RoleMiddleware::class.':administrador')
        ->name('docentes');

    // Gestión de grupos escolares
    Route::middleware(
    RoleMiddleware::class.':administrador,secretaria'
    )->group(function () {

    Route::get('/grupos', [
        GrupoController::class, 'index'
    ])->name('grupos');

    Route::get('/grupos/crear', [
        GrupoController::class, 'create'
    ])->name('grupos.create');

    Route::post('/grupos', [
        GrupoController::class, 'store'
    ])->name('grupos.store');

    Route::get('/grupos/{grupo}', [
        GrupoController::class, 'show'
    ])->name('grupos.show');

    Route::get('/grupos/{grupo}/editar', [
        GrupoController::class, 'edit'
    ])->name('grupos.edit');

    Route::put('/grupos/{grupo}', [
        GrupoController::class, 'update'
    ])->name('grupos.update');

    });

    Route::view('/materias', 'materias')
        ->middleware(RoleMiddleware::class.':administrador')
        ->name('materias');

       // Rutas de Control de Pagos y Ficha de Cobro
    Route::get('/pagos', [PagoController::class, 'index'])
        ->middleware(RoleMiddleware::class.':administrador,cajero')
        ->name('pagos');

    Route::post('/pagos', [PagoController::class, 'store'])
        ->middleware(RoleMiddleware::class.':administrador,cajero')
        ->name('pagos.store');

    Route::patch('/pagos/{pago}/liquidar', [PagoController::class, 'liquidar'])
        ->middleware(RoleMiddleware::class.':administrador,cajero')
        ->name('pagos.liquidar');

    Route::get('/pagos/{pago}/ficha', [PagoController::class, 'ficha'])
        ->middleware(RoleMiddleware::class.':administrador,cajero')
        ->name('pagos.ficha');
        // Gestión de ciclos escolares

    Route::get('/ciclos-escolares', [
    CicloEscolarController::class, 'index'
    ])
    ->middleware(RoleMiddleware::class.':administrador,secretaria')
    ->name('ciclos.index');

    Route::middleware(
    RoleMiddleware::class.':administrador'
    )->group(function () {

    Route::get('/ciclos-escolares/crear', [
        CicloEscolarController::class, 'create'
    ])->name('ciclos.create');

    Route::post('/ciclos-escolares', [
        CicloEscolarController::class, 'store'
    ])->name('ciclos.store');

    Route::get('/ciclos-escolares/{ciclo}/editar', [
        CicloEscolarController::class, 'edit'
    ])->name('ciclos.edit');

    Route::put('/ciclos-escolares/{ciclo}', [
        CicloEscolarController::class, 'update'
    ])->name('ciclos.update');

    Route::patch('/ciclos-escolares/{ciclo}/estado', [
        CicloEscolarController::class, 'cambiarEstado'
    ])->name('ciclos.estado');

    });
    // Gestión de inscripciones escolares

    Route::middleware(
    RoleMiddleware::class.':administrador,secretaria'
    )->group(function () {

    Route::get('/grupos/{grupo}/inscripciones/crear', [
        InscripcionController::class, 'create'
    ])->name('inscripciones.create');

    Route::post('/grupos/{grupo}/inscripciones', [
        InscripcionController::class, 'store'
    ])->name('inscripciones.store');

    Route::patch('/grupos/{grupo}/inscripciones/{inscripcion}/baja', [
        InscripcionController::class, 'baja'
    ])->name('inscripciones.baja');

    });
});
