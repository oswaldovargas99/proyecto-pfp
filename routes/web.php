<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\DatosGeneralesController;
use App\Http\Controllers\SolicitudController;
use App\Http\Controllers\RubroController;
use App\Http\Controllers\OtroRubroController;
use App\Http\Controllers\DocumentacionController;
use App\Http\Controllers\InformeController;
use App\Http\Controllers\CoordinadorController;
use App\Http\Controllers\CoordinadorSolicitudesController;
use App\Http\Controllers\SolicitudesDataTableController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CentroUniversitarioController;
use App\Http\Controllers\ProgramaPosgradoController;



// Ruta pública (bienvenida)
Route::get('/', function () {
    return view('welcome');
});

// Ruta de dashboard general (redirige según rol)
Route::get('/dashboard', function () {
    $rol = auth()->user()->rol;

    return match ($rol) {
        1 => redirect()->route('usuario.dashboard'),
        2 => redirect()->route('coordinador.dashboard'),
        3 => redirect()->route('admin.dashboard'),
        default => abort(403, 'Rol no autorizado'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

// Rutas para perfil de usuario
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==============================
// ✅ RUTAS PROTEGIDAS POR ROL
// ==============================

// Usuario (rol = 1)
Route::middleware(['auth', 'rol:1'])->prefix('usuario')->group(function () {
    Route::get('/dashboard', [UsuarioController::class, 'index'])->name('dashboard');
    
    // Datos Generales
    Route::get('/datos-generales', [DatosGeneralesController::class, 'create'])->name('datos-generales.create');
    Route::post('/datos-generales', [DatosGeneralesController::class, 'store'])->name('datos-generales.store');
    Route::get('/datos-generales/{id}/editar', [DatosGeneralesController::class, 'edit'])->name('datos-generales.edit');
    Route::put('/datos-generales/{id}', [DatosGeneralesController::class, 'update'])->name('datos-generales.update');

    // Solicitud (CRUD limitado para el usuario)
    Route::resource('solicitud', SolicitudController::class)->except(['index', 'destroy', 'show']);
    // Formulario para crear solicitud
    Route::get('/solicitud/crear', [SolicitudController::class, 'create'])->name('solicitud.create');
    Route::post('/solicitud', [SolicitudController::class, 'store'])->name('solicitud.store');
    // Editar solicitud
    Route::get('/solicitud/{id}/edit', [SolicitudController::class, 'edit'])->name('solicitud.edit');
    Route::put('/solicitud/{id}', [SolicitudController::class, 'update'])->name('solicitud.update');
    // Solicitud PDF
    Route::get('/solicitud/pdf/{id}', [SolicitudController::class, 'generarPDF'])->name('solicitud.pdf');

    // Rubros
    Route::get('/rubros', [RubroController::class, 'index'])->name('rubros.index');
    Route::post('/rubros', [RubroController::class, 'store'])->name('rubros.store');
    Route::delete('/rubros/{clave}', [RubroController::class, 'destroy'])->name('rubros.destroy');
    Route::patch('/rubros/{clave}', [RubroController::class, 'update'])->name('rubros.update');

    // Otros Rubros
    Route::resource('otros-rubros', OtroRubroController::class)->names('otros-rubros');

    // Documentación
    Route::get('/documentacion', [DocumentacionController::class, 'create'])->name('documentacion.create');
    Route::post('/documentacion', [DocumentacionController::class, 'store'])->name('documentacion.store');
    Route::put('/documentacion/update/{campo}', [DocumentacionController::class, 'update'])->name('documentacion.update');

    // Informe
    Route::get('/informe', [InformeController::class, 'index'])->name('informe.index');
    Route::get('/informe/create', [InformeController::class, 'create'])->name('informe.create');
    Route::post('/informe', [InformeController::class, 'store'])->name('informe.store');
    Route::get('/informe/{id}', [InformeController::class, 'show'])->name('informe.show');
    Route::get('/informe/{id}/edit', [InformeController::class, 'edit'])->name('informe.edit');
    Route::put('/informe/{id}', [InformeController::class, 'update'])->name('informe.update');
    Route::delete('/informe/{id}', [InformeController::class, 'destroy'])->name('informe.destroy');

});

// Coordinador de Posgrado (rol = 2)
Route::middleware(['auth', 'rol:2'])->prefix('coordinador')->name('coordinador.')->group(function () {
    Route::get('/dashboard', function () {
        return view('coordinador.dashboard');
    })->name('dashboard');

    Route::get('/solicitudes', [CoordinadorSolicitudesController::class, 'index'])->name('solicitudes.index');
    Route::put('/solicitudes/{id}', [CoordinadorSolicitudesController::class, 'updateEstado'])->name('solicitudes.update');
    Route::get('/solicitudes/excel', [CoordinadorSolicitudesController::class, 'exportarExcel'])->name('solicitudes.excel');
    Route::get('/solicitudes/datatables', [SolicitudesDataTableController::class, 'index'])->name('solicitudes.datatables');
}); // ✅ CIERRA AQUÍ EL GRUPO DE RUTAS


// Administrador del Sistema (rol = 3)
Route::middleware(['auth', 'rol:3'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard del administrador
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // CRUD de Centros Universitarios (nombres: admin.centros.*)
    Route::resource('centros', CentroUniversitarioController::class);

    // CRUD de Programas de Posgrado (nombres: admin.programas.*)
    Route::resource('programas', ProgramaPosgradoController::class);

    // CRUD de Programas de Posgrado (nombres: admin.programas.*)
    Route::resource('usuarios', UserController::class)->parameters(['usuarios' => 'usuario']);
});



// Rutas de autenticación
require __DIR__.'/auth.php';
