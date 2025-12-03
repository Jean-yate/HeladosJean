<?php
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;

// Dashboards / controllers por rol (asegúrate de que los namespaces de los archivos coincidan)
use App\Http\Controllers\AdminDashboardController as AdminController;
use App\Http\Controllers\AdminUserController as AdminUserController;
use App\Http\Controllers\AdminProductoController as AdminProductoController;
use App\Http\Controllers\AdminTipoprodController as AdminTipoprodController;

use App\Http\Controllers\EmpleadoDashboardController as EmpleadoController;
use App\Http\Controllers\EmpleadoUserController as EmpleadoUserController;
use App\Http\Controllers\EmpleadoProductoController as EmpleadoProductoController;

use App\Http\Controllers\ClienteDashboardController as ClienteController;
use App\Http\Controllers\ClienteProductoController as ClienteProductoController;


// Route::get('/', [HomeController::class, 'index'])->name('welcome');

/*
|--------------------------------------------------------------------------
| PÁGINAS PÚBLICAS
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'inicio'])->name('inicio');
Route::get('/catalogo', [PageController::class, 'catalogo'])->name('catalogo');
Route::get('/nosotros', [PageController::class, 'nosotros'])->name('nosotros');

/*
|--------------------------------------------------------------------------
| AUTENTICACIÓN
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| HOME (Redirección por rol después del login)
|--------------------------------------------------------------------------
*/
Route::get('/home', [HomeController::class, 'home'])
    ->middleware('auth')
    ->name('home');

/*
|--------------------------------------------------------------------------
| ADMIN (rol: admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        // Dashboard principal (index)
        Route::get('/', [AdminController::class, 'index'])->name('index');

        // CRUD Usuarios (AdminUserController hereda UserController)
        Route::resource('usuarios', AdminUserController::class);

        // CRUD Productos (AdminProductoController hereda ProductoController)
        Route::resource('productos', AdminProductoController::class);

        // CRUD Tipos de Producto (AdminTipoprodController hereda TipoprodController)
        Route::resource('tipoprod', AdminTipoprodController::class);
    });

/*
|--------------------------------------------------------------------------
| EMPLEADO (rol: empleado)
|--------------------------------------------------------------------------
*/
Route::prefix('empleado')
    ->name('empleado.')
    ->middleware(['auth', 'role:empleado'])
    ->group(function () {

        // Dashboard principal (index)
        Route::get('/', [EmpleadoController::class, 'index'])->name('index');

        // Usuarios (EmpleadoUserController limita métodos según permisos internos)
        Route::resource('usuarios', EmpleadoUserController::class);

        // Productos (EmpleadoProductoController)
        Route::resource('productos', EmpleadoProductoController::class);
    });

/*
|--------------------------------------------------------------------------
| CLIENTE (rol: cliente)
|--------------------------------------------------------------------------
*/
Route::prefix('cliente')
    ->name('cliente.')
    ->middleware(['auth', 'role:cliente'])
    ->group(function () {

        // Dashboard principal (index) - si tu ClienteController existe
        Route::get('/', [ClienteController::class, 'index'])->name('index');

        // Productos - si usas controlador separado para productos del cliente
        Route::resource('productos', ClienteProductoController::class)->only(['index', 'show']);
    });
