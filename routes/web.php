<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioControlador;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\OfertaControlador;
use App\Http\Controllers\PostulacionControlador;
use App\Http\Controllers\CalificacionController;

Route::get('/', function () {
    return view('bienvenida');
});
Route::get('/xd', function () {
    return view('Partes.mapas');
});

Route::get('/formulario-login', function () {
    return view('login');
})->name('login');

Route::get('/formulario-registro', function () {
    return view('registro');
})->name('registro');   

Route::get('/redireccion_segun_rol', [App\Http\Controllers\UsuarioControlador::class, 'retornarVista'])->name('redireccion.segun.rol');

/*
Route::get('/index_empleador', function () {
    return view('index_empleador');
})->name('index.empleador');

Route::get('/index_empleado', function () {
    return view('index_empleado');
})->name('index.empleado');*/
/*
Route::get('/index_admin', function () {
    return view('index_admin');
})->name('index.admin');
*/
//Route::get('/index_admin',[App\Http\Controllers\UsuarioControlador::class, 'verificarSesionAdmin'])->name('verificar.sesion.admin');

Route::get('/logout-usuario', [App\Http\Controllers\UsuarioControlador::class, 'logoutUsuario'])->name('logout.usuario');

Route::post('/registrar-usuario', [App\Http\Controllers\UsuarioControlador::class, 'registrarUsuario'])->name('registrar.usuario');
Route::post('/login-usuario', [App\Http\Controllers\UsuarioControlador::class, 'verificarRolUsuario'])->name('login.usuario');

Route::get('/categorias', [OfertaControlador::class, 'getCategorias']);

Route::get('/publicaciones', [OfertaControlador::class, 'index']);

Route::post('/publicaciones', [OfertaControlador::class, 'store']);

Route::post('/postulaciones', [PostulacionControlador::class, 'store']);


Route::get('/notificaciones/no-leidas/{id}', [NotificacionController::class, 'contarNoLeidas']);
Route::get('/notificaciones/{id}', [NotificacionController::class, 'obtenerPorUsuario']);
Route::post('/notificaciones/marcar-leidas/{id}', [NotificacionController::class, 'marcarLeidas']);
Route::post('/notificaciones/check-intersections', [NotificacionController::class, 'checkIntersections']);

Route::post('/calificaciones', [CalificacionController::class, 'store']);
Route::get('/calificaciones/usuario/{id}', [CalificacionController::class, 'getCalificacionesUsuario']);
Route::get('/calificaciones/usuario/{id}/promedio', [CalificacionController::class, 'promedioUsuario']);


Route::get('/partes/mapa',function(){
    return view('Partes.mapas');
});




