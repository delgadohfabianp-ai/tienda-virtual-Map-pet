<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogoController; // ⭐️ ¡IMPORTACIÓN CLAVE para el catálogo!
use Illuminate\Support\Facades\Route;

// Rutas de Vistas y Formularios de Autenticación
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');

// Rutas POST de Autenticación
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Redirección de la raíz a /login
Route::get('/', function () {
    return redirect()->route('login');
});


// Rutas Protegidas (Requieren 'auth')
Route::middleware('auth')->group(function () {

    // ⭐️ RUTA DE USUARIO NORMAL (ROL 2): CATÁLOGO
    Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo');

    // Destino antiguo para el dashboard (solo en caso de que sea necesario)
    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');

    // Destino para Rol 1 (Administrador)
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Ruta de Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
