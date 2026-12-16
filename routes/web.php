<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\MercadoPagoController;
use App\Http\Controllers\Admin\ServiceRequestController as AdminServiceRequestController;
use App\Http\Controllers\ProfileController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/blog', [BlogController::class, 'index'])
    ->name('blog.index');

Route::get('/blog/{post:slug}', [BlogController::class, 'show'])
    ->name('blog.show');

Route::middleware('auth')->group(function () {
    Route::get('/servicios/{service:slug}/solicitar', [ServiceRequestController::class, 'create'])
        ->name('services.request.create');
    Route::post('/servicios/{service:slug}/solicitar', [ServiceRequestController::class, 'store'])
        ->name('services.request.store');

    Route::get('/contrataciones/{serviceRequest}/pagar', [MercadoPagoController::class, 'checkout'])
        ->name('payments.checkout');
    Route::get('/perfil', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::put('/perfil', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::get('/mis-contrataciones', [ServiceRequestController::class, 'index'])
        ->name('services.requests.index');
    Route::patch('/mis-contrataciones/{serviceRequest}/cancelar', [ServiceRequestController::class, 'cancel'])
        ->name('services.requests.cancel');
});

// Retornos de Mercado Pago
Route::get('/pago/exitoso', [MercadoPagoController::class, 'success'])
    ->name('payments.success');

Route::get('/pago/rechazado', [MercadoPagoController::class, 'failure'])
    ->name('payments.failure');

Route::get('/pago/pendiente', [MercadoPagoController::class, 'pending'])
    ->name('payments.pending');

Route::get('/registro', [AuthController::class, 'createRegister'])
    ->name('register.create');
Route::post('/registro', [AuthController::class, 'storeRegister'])
    ->name('register.store');

Route::post('/mercadopago/webhook', [MercadoPagoController::class, 'webhook'])
    ->name('payments.webhook');

Route::get('/ingresar', [AuthController::class, 'createLogin'])
    ->name('login');
Route::post('/ingresar', [AuthController::class, 'storeLogin'])
    ->middleware('throttle:5,1')
    ->name('login.store');
Route::post('/cerrar-sesion', [AuthController::class, 'destroy'])
    ->name('logout');

// Autenticación del panel de administración
Route::get('/admin/login', [AdminAuthController::class, 'create'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('admin.login.store');

Route::post('/admin/logout', [AdminAuthController::class, 'destroy'])
    ->name('admin.logout');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');

        Route::resource('posts', PostController::class)
            ->except(['show']);

        Route::get('contrataciones', [AdminServiceRequestController::class, 'index'])
            ->name('service-requests.index');
    });
