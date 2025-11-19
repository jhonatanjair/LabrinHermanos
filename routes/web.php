<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ValorizacionController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\ConductorController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ViajeController;
use App\Http\Controllers\MantenimientoController;
use App\Http\Controllers\CombustibleController;



Route::view('/dashboard', 'dashboard.index')->name('dashboard.index');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Rutas para Roles (Blade)
Route::get('/roles', [RolController::class, 'index'])->name('roles.index');
Route::get('/roles/create', [RolController::class, 'create'])->name('roles.create');
Route::post('/roles', [RolController::class, 'store'])->name('roles.store');
Route::get('/roles/{id}/edit', [RolController::class, 'edit'])->name('roles.edit');
Route::put('/roles/{id}', [RolController::class, 'update'])->name('roles.update');
Route::delete('/roles/{id}', [RolController::class, 'destroy'])->name('roles.destroy');

// Rutas para Usuarios (Blade)
Route::resource('usuarios', UsuarioController::class);
Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
Route::get('/usuarios/{id}/edit', [UsuarioController::class, 'edit'])->name('usuarios.edit');
Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])->name('usuarios.update');
Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');

//Rutas para Vehiculos
Route::resource('vehiculos', VehiculoController::class);

//Ruta para Sueldos
Route::resource('empleados', EmpleadoController::class);

//Ruta para Valorizaciones
Route::resource('valorizaciones', ValorizacionController::class);

//Ruta para proveedores
Route::resource('proveedores', ProveedorController::class);

//Ruta para conductores
Route::resource('conductores', ConductorController::class);

//Ruta para viajes
Route::resource('viajes', ViajeController::class);

//Ruta para mantenimientos
Route::resource('mantenimientos', MantenimientoController::class);

//Ruta para combustiblr
Route::resource('combustible', CombustibleController::class);


 