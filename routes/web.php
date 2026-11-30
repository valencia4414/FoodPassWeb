<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistorialController;
use App\Http\Controllers\MenuDigitalController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\CanjeController;
use App\Http\Controllers\HarvestLedgerController;
use App\Http\Controllers\PlatilloController;
use App\Http\Controllers\RestauranteController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\CuentaController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\ApiUsersController;
use App\Http\Controllers\Admin\AdminBeneficiariosController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
    Route::post('/auth/register', [RegisterController::class, 'register'])->name('auth.register');
    Route::post('/api/register', [RegisterController::class, 'register'])->name('api.register');

    Route::get('/otp/verify', [OtpController::class, 'show'])->name('otp.verify');
    Route::post('/otp/verify', [OtpController::class, 'verify'])->name('otp.verify.post');
    Route::post('/otp/resend', [OtpController::class, 'resend'])->name('otp.resend');

    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
    Route::post('/auth/google/vincular', [GoogleAuthController::class, 'vincularDirecto'])->name('auth.google.vincular');

    Route::get('/forgot-password', function () {
        if (view()->exists('login_foodpass.forgot-password')) {
            return view('login_foodpass.forgot-password');
        }
        return view('auth.forgot-password');
    })->name('password.request');

    Route::post('/forgot-password', [PasswordResetController::class, 'store'])->name('password.email');

    Route::get('/reset-password/{token}', function ($token) {
        return view('login_foodpass.reset-password', ['token' => $token]);
    })->name('password.reset');

    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::match(['get', 'post'], '/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/privacidad', function () {
    return view('privacidad');
})->name('privacidad');

Route::middleware('auth')->group(function () {
    Route::get('/notificaciones', [NotificationController::class, 'index'])->name('notificaciones.index');
    Route::post('/notificaciones/leer', [NotificationController::class, 'markAsRead'])->name('notificaciones.leer');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/historial', [HistorialController::class, 'index'])->name('historial');
    Route::get('/historial/canjes', [HistorialController::class, 'canjes'])->name('historial.canjes');

    Route::get('/menu-digital', [MenuDigitalController::class, 'index'])->name('menu-digital');
    Route::post('/menu-digital/pedido', [PedidoController::class, 'storeWeb'])->name('pedido.store.web');

    // Perfil y Seguridad
    Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
    Route::put('/perfil/password', [PerfilController::class, 'updatePassword'])->name('perfil.password');
    Route::get('/perfil/seguridad', [PerfilController::class, 'seguridad'])->name('perfil.seguridad');
    Route::get('/perfil/sesiones', [PerfilController::class, 'sesiones'])->name('perfil.sesiones');
    Route::get('/perfil/historial', [PerfilController::class, 'historialInicios'])->name('perfil.historial');
    Route::get('/perfil/ayuda', [PerfilController::class, 'ayuda'])->name('perfil.ayuda');
    Route::get('/perfil/soporte', [PerfilController::class, 'soporte'])->name('perfil.soporte');
    Route::delete('/usuarios/mi-cuenta', [CuentaController::class, 'destroy'])->name('cuenta.destroy');

    Route::get('/canje', [CanjeController::class, 'index'])->name('canje');
    Route::post('/canje', [CanjeController::class, 'store'])->name('canje.store');
    Route::post('/canje/validar', [CanjeController::class, 'validar'])
        ->middleware('role:admin,restaurante,operador_restaurante,cajero')
        ->name('canje.validar');

    Route::get('/harvest-ledger', [HarvestLedgerController::class, 'index'])->name('harvest-ledger');

    Route::get('/soporte', [TicketController::class, 'index'])->name('soporte.index');
    Route::post('/soporte', [TicketController::class, 'store'])->name('soporte.store');
    Route::get('/soporte/{id}', [TicketController::class, 'show'])->name('soporte.show');
    Route::post('/soporte/{id}/responder', [TicketController::class, 'responder'])->name('soporte.responder');
    Route::patch('/soporte/{id}/estado', [TicketController::class, 'cambiarEstado'])->name('soporte.estado');

    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin,restaurante,operador_restaurante')
        ->group(function () {
            Route::middleware('role:admin')->group(function () {
                Route::get('usuarios', [ApiUsersController::class, 'index'])->name('users.index');
                Route::put('usuarios/{id}', [ApiUsersController::class, 'update'])->name('users.update');
                Route::delete('usuarios/{id}', [ApiUsersController::class, 'destroy'])->name('users.destroy');
            });

            Route::resource('restaurantes', RestauranteController::class);
            Route::resource('platillos', PlatilloController::class);
            Route::patch('platillos/{platillo}/disponibilidad', [PlatilloController::class, 'toggleDisponibilidad'])->name('platillos.disponibilidad');

            Route::get('beneficiarios', [AdminBeneficiariosController::class, 'index'])->name('beneficiarios');
            Route::post('beneficiarios', [AdminBeneficiariosController::class, 'store'])->name('beneficiarios.store');
            Route::post('beneficiarios/subir-archivo', [AdminBeneficiariosController::class, 'subirArchivo'])->name('beneficiarios.subir');
            Route::get('beneficiarios/descargar-archivo/{id}', [AdminBeneficiariosController::class, 'descargarArchivoCarga'])->name('beneficiarios.cargas.descargar');
            Route::match(['post', 'patch'], 'beneficiarios/{id}/toggle-activo', [AdminBeneficiariosController::class, 'toggleActivo'])->name('beneficiarios.toggle');
            Route::delete('beneficiarios/{id}', [AdminBeneficiariosController::class, 'destroy'])->name('beneficiarios.destroy');

            Route::get('canjes', [AdminBeneficiariosController::class, 'canjes'])->name('canjes');
            Route::patch('canjes/{id}/estado', [AdminBeneficiariosController::class, 'actualizarEstadoCanje'])->name('canjes.estado');
        });
});