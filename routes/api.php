<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FoodPassApiController;

/*
|--------------------------------------------------------------------------
| API Routes - FoodPass Unificada (Móvil y Web)
|--------------------------------------------------------------------------
| Rutas consumidas tanto por la aplicación Web como por la aplicación Móvil
| para garantizar consistencia bidireccional inmediata en tiempo real.
*/

// Rutas Públicas de Autenticación
Route::prefix('auth')->group(function () {
    Route::post('/login', [FoodPassApiController::class, 'login']);
    Route::post('/register', [FoodPassApiController::class, 'register']);
    Route::post('/forgot-password', [FoodPassApiController::class, 'forgotPassword']);
    Route::post('/verify-otp', [FoodPassApiController::class, 'verifyOtp']);
    Route::post('/reset-password', [FoodPassApiController::class, 'resetPassword']);
});

// Alias directo para clientes móviles que llamen a /api/login o /api/register directamente
Route::post('/login', [FoodPassApiController::class, 'login']);
Route::post('/register', [FoodPassApiController::class, 'register']);

// Diagnóstico de integración Web ↔ Móvil (público)
Route::get('/system/health', [FoodPassApiController::class, 'health']);

// Rutas Públicas de Catálogo de Menú y Categorías
Route::get('/categorias', [FoodPassApiController::class, 'getCategorias']);
Route::get('/platillos', [FoodPassApiController::class, 'getPlatillos']);
Route::get('/platillos/{id}', [FoodPassApiController::class, 'showPlatillo'])->whereNumber('id');

// Rutas Protegidas mediante Bearer Token (App Móvil & API Web)
// IMPORTANTE: Las rutas literales (/pedidos/me) DEBEN declararse ANTES de /pedidos/{id}
Route::middleware('auth.api')->group(function () {

    // Dashboard Móvil / Resumen del Usuario
    Route::get('/dashboard/summary', [FoodPassApiController::class, 'getDashboardSummary']);

    // Perfil de Usuario
    Route::get('/users/me', [FoodPassApiController::class, 'getProfile']);
    Route::put('/users/me', [FoodPassApiController::class, 'updateProfile']);

    // Gestión de Pedidos por el Usuario
    Route::get('/pedidos/me', [FoodPassApiController::class, 'getMisPedidos']);
    Route::get('/pedidos/{id}', [FoodPassApiController::class, 'getPedidoDetail'])->whereNumber('id');
    Route::post('/pedidos', [FoodPassApiController::class, 'createPedido']);

    // Actualización de Estado de Pedido (Admin/Operador o cancelación por usuario)
    Route::patch('/pedidos/{id}/status', [FoodPassApiController::class, 'updatePedidoEstado'])->whereNumber('id');
    Route::patch('/pedidos/{id}/estado', [FoodPassApiController::class, 'updatePedidoEstado'])->whereNumber('id');

    // Beneficios SENA y Códigos QR
    Route::get('/canjes/me', [FoodPassApiController::class, 'getMisCanjes']);
    Route::post('/canje/generar-qr', [FoodPassApiController::class, 'generarQrBeneficio']);
    Route::post('/canje/validar', [FoodPassApiController::class, 'validarQrCanje']);

    // Notificaciones y Push Tokens (Móvil)
    Route::get('/notificaciones', [FoodPassApiController::class, 'getNotificaciones']);
    Route::patch('/notificaciones/{id}/leer', [FoodPassApiController::class, 'marcarNotificacionLeida'])->whereNumber('id');
    Route::post('/push-tokens', [FoodPassApiController::class, 'registerPushToken']);
    Route::delete('/push-tokens', [FoodPassApiController::class, 'unregisterPushToken']);

    // Administración de Platillos (Admin Móvil & Admin Web)
    Route::post('/platillos', [FoodPassApiController::class, 'storePlatillo']);
    Route::put('/platillos/{id}', [FoodPassApiController::class, 'updatePlatillo'])->whereNumber('id');
    Route::patch('/platillos/{id}/disponibilidad', [FoodPassApiController::class, 'toggleDisponibilidadPlatillo'])->whereNumber('id');
    Route::delete('/platillos/{id}', [FoodPassApiController::class, 'destroyPlatillo'])->whereNumber('id');

    // Bandeja de Pedidos, Beneficiarios y Canjes para Administradores
    Route::get('/admin/pedidos', [FoodPassApiController::class, 'getAdminPedidos']);
    Route::get('/admin/beneficiarios', [FoodPassApiController::class, 'getAdminBeneficiarios']);
    Route::post('/admin/beneficiarios', [FoodPassApiController::class, 'storeAdminBeneficiario']);
    Route::patch('/admin/beneficiarios/{id}/toggle', [FoodPassApiController::class, 'toggleBeneficiario'])->whereNumber('id');
    Route::get('/admin/canjes', [FoodPassApiController::class, 'getAdminCanjes']);
});

// Rutas Públicas de Consulta de Estado de Pedido (polling móvil)
// Declaradas DESPUÉS de /pedidos/me y restringidas a IDs numéricos.
// Solo exponen el estado resumido; el detalle completo requiere autenticación.
Route::get('/pedidos/{id}/status', [FoodPassApiController::class, 'getPedidoStatus'])->whereNumber('id');
