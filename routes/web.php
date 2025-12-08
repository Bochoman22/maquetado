<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\TareaController;
use App\Http\Controllers\Tarea1Controller;
use App\Http\Controllers\EjercicioController;
use App\Http\Controllers\ExamenController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\EntregaExamenController; 

// ------------------- PÁGINAS PRINCIPALES -------------------

Route::view('/', 'index')->name('inicio');
Route::view('/welcome', 'welcome')->name('welcome');
Route::view('/index', 'index')->name('index');
Route::view('/login', 'login')->name('login');
Route::view('/registro', 'usuario.registro')->name('registro');
Route::view('/config', 'config')->name('config');
Route::view('/inicio', 'index')->name('inicio.pagina');

// ------------------- MENÚ -------------------

Route::view('/menu', 'menu.menu')->name('menu');
Route::view('/pie', 'menu.pie')->name('pie');

// ------------------- CREAR -------------------

Route::view('/crearexamen', 'crear.crearexamen')->name('crear.examen');
Route::view('/creartarea', 'crear.creartarea')->name('crear.tarea');
Route::view('/creartrabajo', 'crear.creartrabajo')->name('crear.trabajo');
Route::get('/crearEjercicio', [EjercicioController::class, 'create'])->name('ejercicios.crear');
Route::post('/ejercicios', [EjercicioController::class, 'store'])->name('ejercicios.store');

// ------------------- EDITAR -------------------

Route::view('/editarexamen', 'editar.editarexamen')->name('editar.examen');
Route::view('/editartarea', 'editar.editartarea')->name('editar.tarea');
Route::view('/editartrabajo', 'editar.editartrabajo')->name('editar.trabajo');
Route::view('/editarusuario', 'editar.editarUsu')->name('editar.usuario');
Route::get('/ejercicios/{ejercicio}/editar', [EjercicioController::class, 'edit'])->name('ejercicios.editar');
Route::put('/ejercicios/{ejercicio}', [EjercicioController::class, 'update'])->name('ejercicios.actualizar');

// ------------------- CALIFICAR -------------------

Route::view('/calificarexamen', 'calificar.calificarexamen')->name('calificar.examen');
Route::view('/calificartarea', 'calificar.calificartarea')->name('calificar.tarea');
Route::view('/calificartrabajo', 'calificar.calificartrabajo')->name('calificar.trabajo');

// ------------------- USUARIOS -------------------

Route::view('/guardarusuario', 'usuario.guardar_usuario')->name('usuario.guardar');

// CRUD Usuariosx
Route::get('/usuario', [UsuarioController::class, 'ver'])->name('usuario.ver');
Route::post('/insertarusuario', [UsuarioController::class, 'insertar'])->name('usuario.insertar');
Route::get('/usuario/{id}/editar', [UsuarioController::class, 'editar'])->name('usuario.editar');
Route::put('/usuario/{id}', [UsuarioController::class, 'actualizar'])->name('usuario.actualizar');
Route::delete('/usuario/{id}', [UsuarioController::class, 'eliminar'])->name('usuario.eliminar');

Route::view('/verificarsesion', 'usuario.verificar_sesion')->name('usuario.verificar');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ------------------- REPORTES -------------------

Route::view('/grafica', 'reportes.grafica')->name('reportes.grafica');
Route::view('/reportes', 'reportes.reportes')->name('reportes');

// ------------------- RESPALDO -------------------

Route::view('/respaldo', 'respaldo.respaldo')->name('respaldo');

// ------------------- CORREOS -------------------

Route::view('/recuperar', 'Correos.recuperar')->name('correo.recuperar');
Route::view('/resetpassword', 'Correos.reset_password')->name('correo.reset');
Route::view('/restablecer', 'Correos.restablecer')->name('correo.restablecer');
Route::view('/enviarcorreo', 'Correos.enviar_correo')->name('correo.enviar');

// ------------------- NAVBAR -------------------

// TRABAJOS
Route::view('/trabajos/crear', 'crear.creartrabajo')->name('trabajos.crear');
Route::view('/trabajos/editar', 'editar.editartrabajo')->name('trabajos.editar');
Route::view('/trabajos/calificar', 'calificar.calificartrabajo')->name('trabajos.calificar');

// TAREAS 
Route::view('/tareas/crear', 'crear.creartarea')->name('tareas.crear');
Route::view('/tareas/calificar', 'calificar.calificartarea')->name('tareas.calificar');

// EXÁMENES
Route::view('/examenes/crear', 'crear.crearexamen')->name('examenes.crear');
// Route::view('/examenes/editar', 'editar.editarexamen')->name('examenes.editar'); // ❌ ya no se usa
Route::view('/examenes/calificar', 'calificar.calificarexamen')->name('examenes.calificar');

// CALIFICACIÓN GENERAL
Route::view('/calificaciones/general', 'reportes.grafica')->name('calificaciones.general');

// RESPALDO (navbar)
Route::view('/respaldo-sistema', 'respaldo.respaldo')->name('respaldo.index');

// ------------------- AUTENTICACIÓN -------------------

Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/registro', [AuthController::class, 'registro'])->name('registro.post');
Route::post('/guardarusuario', [AuthController::class, 'registro'])->name('guardar.usuario.post');

// CRUD alternativo usuarios
Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
Route::post('/usuarios', [UsuarioController::class, 'guardar'])->name('usuarios.guardar');
Route::get('/usuarios/{id}/editar', [UsuarioController::class, 'editar'])->name('usuarios.editar');
Route::put('/usuarios/{id}', [UsuarioController::class, 'actualizar'])->name('usuarios.actualizar');
Route::delete('/usuarios/{id}', [UsuarioController::class, 'eliminar'])->name('usuarios.eliminar');

// ------------------- RECUPERACIÓN DE CONTRASEÑA -------------------

Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('/reset-password', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');

// (También se mantienen tus rutas existentes de recuperación si las necesitas)
Route::get('/recuperar', [PasswordResetController::class, 'showRecuperarForm'])->name('recuperar');
Route::post('/recuperar', [PasswordResetController::class, 'sendResetLink'])->name('recuperar.send');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('reset.password.form');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('reset.password');

// ------------------- TAREAS (FUNCIONALES, SIN DUPLICADOS) -------------------

Route::get('/tareas', [TareaController::class, 'index'])->name('tareas.index');

// Crear
Route::get('/tareas/crear', [TareaController::class, 'create'])->name('tareas.crear');
Route::post('/tareas', [TareaController::class, 'store'])->name('tareas.store');

// Mostrar tarea
Route::get('/tareas/{tarea}', [TareaController::class, 'show'])->name('tareas.show');

// Ver archivo
Route::get('/tareas/{tarea}/archivo/{archivoId}', [TareaController::class, 'archivo'])->name('tareas.archivo');

// Editar / Actualizar (Tarea1Controller)
Route::get('/tareas/{id}/editar', [Tarea1Controller::class, 'edit'])->name('tareas.editar');
Route::put('/tareas/{id}', [Tarea1Controller::class, 'update'])->name('tareas.actualizar');

// Eliminar tarea
Route::delete('/tareas/{id}', [TareaController::class, 'destroy'])->name('tareas.destroy');

// Calificar tarea (rutas RESTful para calificar)
Route::get('/tareas/{tarea}/calificar', [TareaController::class, 'calificar'])->name('tareas.calificar');
Route::post('/tareas/{tarea}/calificar', [TareaController::class, 'guardarCalificacion'])->name('tareas.calificar.guardar');

// ------------------- EJERCICIOS -------------------

Route::get('/ejercicios', [EjercicioController::class, 'index'])->name('ejercicios.index');

// Crear
Route::get('/ejercicios/crear', [EjercicioController::class, 'create'])->name('ejercicios.crear');
Route::post('/ejercicios', [EjercicioController::class, 'store'])->name('ejercicios.store');

// Mostrar ejercicio
Route::get('/ejercicios/{id}', [EjercicioController::class, 'show'])->name('ejercicios.show');

// Ver / descargar archivo de ejercicio (NUEVA RUTA)
Route::get('/ejercicios/{ejercicio}/archivo/{archivo}', [EjercicioController::class, 'archivo'])->name('ejercicios.archivo');

// Editar / Actualizar
Route::get('/ejercicios/{id}/editar', [EjercicioController::class, 'edit'])->name('ejercicios.editar');
Route::put('/ejercicios/{id}', [EjercicioController::class, 'update'])->name('ejercicios.actualizar');

// Eliminar
Route::delete('/ejercicios/{id}', [EjercicioController::class, 'destroy'])->name('ejercicios.eliminar');

// Eliminar archivo individual
Route::delete('/ejercicios/{ejercicio}/archivo/{archivo}', [EjercicioController::class, 'eliminarArchivo'])->name('ejercicios.archivo.eliminar');

// Eliminar enlace individual
Route::delete('/ejercicios/{ejercicio}/enlace/{enlace}', [EjercicioController::class, 'eliminarEnlace'])->name('ejercicios.enlace.eliminar');

// ------------------- EXÁMENES (grupo, sin duplicados) -------------------

Route::prefix('examenes')->group(function () {
    Route::get('/', [ExamenController::class,'index'])->name('examenes.index');
    Route::get('/crear', [ExamenController::class,'crear'])->name('examenes.crear');
    Route::post('/', [ExamenController::class,'store'])->name('examenes.store');
    Route::get('/{id}', [ExamenController::class,'show'])->name('examenes.show');
    Route::get('/{id}/editar', [ExamenController::class,'editar'])->name('examenes.editar');
    Route::put('/{id}', [ExamenController::class,'update'])->name('examenes.update');
    Route::delete('/{id}', [ExamenController::class,'destroy'])->name('examenes.destroy');

    // ruta para ver/descargar archivo
    Route::get('/{examen}/archivo/{archivo}', [ExamenController::class,'file'])->name('examenes.archivo');
});

// ------------------ REPORTES ------------------------

Route::get('/reports/users/excel', [ReportController::class, 'exportExcel'])->name('reports.users.excel');
Route::get('/reports/users/pdf',   [ReportController::class, 'exportPdf'])->name('reports.users.pdf');

// Ejercicios
Route::get('/reports/ejercicios/excel', [ReportController::class, 'exportEjerciciosExcel'])->name('reports.ejercicios.excel');
Route::get('/reports/ejercicios/pdf',   [ReportController::class, 'exportEjerciciosPdf'])->name('reports.ejercicios.pdf');

// Exámenes
Route::get('/reports/examenes/excel', [ReportController::class, 'exportExamenesExcel'])->name('reports.examenes.excel');
Route::get('/reports/examenes/pdf',   [ReportController::class, 'exportExamenesPdf'])->name('reports.examenes.pdf');

// Tareas
Route::get('/reports/tareas/excel', [ReportController::class, 'exportTareasExcel'])->name('reports.tareas.excel');
Route::get('/reports/tareas/pdf',   [ReportController::class, 'exportTareasPdf'])->name('reports.tareas.pdf');

// ------------------- LOGOUT REAL -------------------

Route::view('/salir', 'salir')->name('salir');

Route::post('/logout', function () {
    auth()->logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/login');
})->name('logout');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//------------------- salir automatico -----------------------------


// ------------------- CALIFICACIÓN DE TAREAS (ENTREGAS) -------------------

// Mostrar todas las entregas de una tarea (lista para el docente)
Route::get('/tareas/{tarea}/entregas', [TareaController::class, 'entregas'])
    ->name('tareas.entregas')
    ->middleware(['auth']);

// Ver una entrega individual (detalle)
Route::get('/tareas/{tarea}/entrega/{entrega}', [TareaController::class, 'verEntrega'])
    ->name('tareas.entrega.ver')
    ->middleware(['auth']);

// Calificar / guardar calificación de una entrega (profesor)
Route::post('/entregas/{entrega}/calificar', [TareaController::class, 'calificarEntrega'])
    ->name('entregas.calificar')
    ->middleware(['auth']);

// (Opcional) actualizar calificaciones en lote — si lo necesitas
Route::post('/entregas/calificar/bulk', [TareaController::class, 'bulkActualizar'])
    ->name('entregas.calificar.bulk')
    ->middleware(['auth']);


// ------------------- ENTREGAS / CALIFICACIÓN DE EXÁMENES -------------------

Route::middleware(['auth'])->group(function () {

    // Lista de entregas por examen
    Route::get('/examenes/{examen}/entregas', [EntregaExamenController::class, 'index'])
        ->name('examenes.entregas');

    // Ver / editar / calificar una entrega específica
    Route::get('/examenes/{examen}/entregas/{entrega}/editar', [EntregaExamenController::class, 'edit'])
        ->name('examenes.entregas.editar');

    // Guardar cambios (respuesta editada + calificación)
    Route::put('/examenes/entregas/{entrega}', [EntregaExamenController::class, 'update'])
        ->name('examenes.entregas.update');
});

// LISTA NUEVA DE EXÁMENES (vista + lógica nueva) - TERMINA EN 1
Route::get('/examenes1', [ExamenController::class, 'index1'])
    ->name('examenes.index1');

    Route::get('/respaldo/generar', [BackupController::class, 'backup'])
    ->name('respaldo.generar');

    // ------------------- RESPALDO -------------------
Route::view('/respaldo', 'respaldo.respaldo')->name('respaldo');

// Generar respaldo (descargar o crear archivo)
Route::get('/backup/create', [BackupController::class, 'backup'])
    ->name('backup.create');

// Restaurar respaldo (subir .sql)
Route::post('/backup/restore', [BackupController::class, 'restore'])
    ->name('backup.restore');
