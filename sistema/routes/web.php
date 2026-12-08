<?php

use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\CalificacionController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\EnsureActiveUser;
use App\Http\Middleware\EnsureTwoFactorEnabled;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\PagoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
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

    Route::post('/calificaciones/inscribir', [CalificacionController::class, 'inscribirRapido'])
        ->middleware(RoleMiddleware::class.':administrador,docente')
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

    Route::view('/grupos', 'grupos')
        ->middleware(RoleMiddleware::class.':administrador,secretaria')
        ->name('grupos');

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
    // SCRUM-24: Gestión de usuarios y roles
    Route::middleware([
    RoleMiddleware::class.':administrador',
    'password.confirm',
    ])->group(function () {

    Route::resource('usuarios', UsuarioController::class)
        ->only([
            'index',
            'create',
            'store',
            'edit',
            'update',
        ])
        ->parameters([
            'usuarios' => 'usuario',
        ]);

    Route::patch(
        '/usuarios/{usuario}/estado',
        [UsuarioController::class, 'cambiarEstado']
    )->name('usuarios.estado');

});

});
