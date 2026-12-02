<?php
/**
 * =================================================================
 *  PRUEBAS DE INTEGRACIÓN WEB ↔ API ↔ MÓVIL — FoodPass Unificada
 * =================================================================
 *
 *  Este archivo valida la integración bidireccional entre:
 *    - La aplicación Web  (Laravel / Blade)
 *    - La API REST unificada (/api/*)
 *    - La aplicación Móvil (React Native / Expo)
 *
 *  Se realizan llamadas HTTP reales al servidor Laravel que se ejecuta
 *  en http://127.0.0.1:8000  y se comunica con la misma base de datos
 *  MySQL (foodpass_v2_db) que usa la Web.
 *
 *  Estructura de Pruebas
 *  ─────────────────────
 *   MÓDULO 1 — Autenticación (Login) Web y Móvil
 *   MÓDULO 2 — Gestión de Platillos por Admin (Web y Móvil)
 *   MÓDULO 3 — Visibilidad de Platillos para Usuarios (Web y Móvil)
 *   MÓDULO 4 — Pedidos: creación desde Móvil, visibilidad en ambas partes
 *   MÓDULO 5 — Cambio de Estado de Pedido por Admin (bidireccional)
 *   MÓDULO 6 — Gestión de Perfil de Usuario (Móvil y Web)
 *   MÓDULO 7 — Beneficiarios y Canjes QR SENA (bidireccional)
 *   MÓDULO 8 — Validación de seguridad (acceso no autorizado)
 *
 *  Requisitos: PHP 8.2+, MySQL activo, Laravel servidor en puerto 8000
 *
 *  Ejecución:
 *    php PRUEBAS_INTEGRACION/test_integracion_completa.php
 * =================================================================
 */

$BASE_URL = 'http://127.0.0.1:8000/api';

// Contadores de pruebas
$totalPassed  = 0;
$totalFailed  = 0;
$totalSkipped = 0;
$testResults  = [];

// ───────────────────────────────────────────
// FUNCIONES DE UTILIDAD
// ───────────────────────────────────────────

function httpRequest(string $method, string $url, array $headers = [], ?array $body = null): array {
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_CUSTOMREQUEST  => strtoupper($method),
        CURLOPT_HTTPHEADER     => array_merge([
            'Accept: application/json',
            'Content-Type: application/json',
        ], $headers),
    ]);

    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error    = curl_error($ch);
    curl_close($ch);

    if ($error) {
        return ['status' => 0, 'body' => null, 'raw' => '', 'error' => $error];
    }

    return [
        'status' => $httpCode,
        'body'   => json_decode($response, true),
        'raw'    => $response,
        'error'  => null,
    ];
}

function assert_test(bool $condition, string $testName, string $detail = ''): void {
    global $totalPassed, $totalFailed, $testResults;
    if ($condition) {
        echo "  ✅ PASS — {$testName}\n";
        $totalPassed++;
        $testResults[] = ['status' => 'PASS', 'name' => $testName, 'detail' => $detail];
    } else {
        echo "  ❌ FAIL — {$testName}" . ($detail ? " → {$detail}" : '') . "\n";
        $totalFailed++;
        $testResults[] = ['status' => 'FAIL', 'name' => $testName, 'detail' => $detail];
    }
}

function skip_test(string $testName, string $reason): void {
    global $totalSkipped, $testResults;
    echo "  ⏭️  SKIP — {$testName} → {$reason}\n";
    $totalSkipped++;
    $testResults[] = ['status' => 'SKIP', 'name' => $testName, 'detail' => $reason];
}

function module_header(string $title): void {
    echo "\n" . str_repeat('═', 70) . "\n";
    echo "  {$title}\n";
    echo str_repeat('═', 70) . "\n";
}

function sub_header(string $title): void {
    echo "\n  ── {$title} ──\n";
}

// ═══════════════════════════════════════════
// VERIFICAR CONEXIÓN AL SERVIDOR
// ═══════════════════════════════════════════
echo "\n" . str_repeat('█', 70) . "\n";
echo "  PRUEBAS DE INTEGRACIÓN — FOODPASS WEB ↔ API ↔ MÓVIL\n";
echo "  Servidor: {$BASE_URL}\n";
echo "  Fecha:    " . date('Y-m-d H:i:s') . "\n";
echo str_repeat('█', 70) . "\n";

$ping = httpRequest('GET', str_replace('/api', '/up', $BASE_URL));
if ($ping['status'] !== 200) {
    echo "\n  ⚠️  ERROR: No se puede conectar al servidor Laravel.\n";
    echo "  Asegúrate de ejecutar: php artisan serve --host=127.0.0.1 --port=8000\n\n";
    exit(1);
}
echo "\n  🟢 Servidor Laravel activo y respondiendo.\n";

// ═══════════════════════════════════════════
// MÓDULO 1 — AUTENTICACIÓN
// ═══════════════════════════════════════════
module_header('MÓDULO 1 — AUTENTICACIÓN (Login Web & Móvil)');

// 1.1 Login Admin (usado tanto en Web como en Móvil)
sub_header('1.1 Login Admin — POST /api/auth/login');
$loginAdmin = httpRequest('POST', "{$BASE_URL}/auth/login", [], [
    'email'    => 'admin@foodpass.com',
    'password' => 'admin123',
]);
assert_test($loginAdmin['status'] === 200, 'Admin login responde 200 OK');
assert_test(
    isset($loginAdmin['body']['token']) || isset($loginAdmin['body']['data']['token']),
    'Admin login devuelve un token JWT válido'
);
$adminToken = $loginAdmin['body']['token'] ?? $loginAdmin['body']['data']['token'] ?? '';
$adminUser  = $loginAdmin['body']['user'] ?? $loginAdmin['body']['data']['user'] ?? [];
assert_test(!empty($adminToken), 'Token de admin no está vacío');
assert_test(
    ($adminUser['role'] ?? '') === 'admin',
    'El rol retornado es "admin"',
    'role=' . ($adminUser['role'] ?? 'N/A')
);
echo "    → Token Admin: " . substr($adminToken, 0, 40) . "...\n";

// 1.2 Login Usuario Beneficiario (solo desde Móvil)
sub_header('1.2 Login Usuario Beneficiario — POST /api/auth/login');
$loginBenef = httpRequest('POST', "{$BASE_URL}/auth/login", [], [
    'email'    => 'carlos.aprendiz@soy.sena.edu.co',
    'password' => 'admin123',
]);
assert_test($loginBenef['status'] === 200, 'Beneficiario login responde 200 OK');
$benefToken = $loginBenef['body']['token'] ?? $loginBenef['body']['data']['token'] ?? '';
$benefUser  = $loginBenef['body']['user'] ?? $loginBenef['body']['data']['user'] ?? [];
assert_test(!empty($benefToken), 'Token de beneficiario no vacío');
echo "    → Token Beneficiario: " . substr($benefToken, 0, 40) . "...\n";
echo "    → Nombre: " . ($benefUser['nombre'] ?? $benefUser['name'] ?? 'N/A') . "\n";

// 1.3 Login con credenciales inválidas
sub_header('1.3 Login Inválido');
$loginBad = httpRequest('POST', "{$BASE_URL}/auth/login", [], [
    'email'    => 'noexiste@test.com',
    'password' => 'wrongpass',
]);
assert_test($loginBad['status'] === 401 || $loginBad['status'] === 422, 'Login inválido rechazado (401/422)');
assert_test(
    ($loginBad['body']['success'] ?? true) === false,
    'Body indica success:false para credenciales inválidas'
);

// 1.4 Login vía ruta alias /api/login (compatibilidad móvil)
sub_header('1.4 Login alias directo /api/login');
$loginAlias = httpRequest('POST', "{$BASE_URL}/login", [], [
    'email'    => 'admin@foodpass.com',
    'password' => 'admin123',
]);
assert_test($loginAlias['status'] === 200, 'Login alias /api/login también funciona (200 OK)');

// ═══════════════════════════════════════════
// MÓDULO 2 — GESTIÓN DE PLATILLOS POR ADMIN
// ═══════════════════════════════════════════
module_header('MÓDULO 2 — ADMIN: Gestión de Platillos (Crear, Editar, Toggle)');

// 2.1 Admin CREA un nuevo platillo vía API (simulando acción desde Web o Móvil)
sub_header('2.1 Admin crea platillo — POST /api/platillos');
$timestamp = time();
$newPlatillo = httpRequest('POST', "{$BASE_URL}/platillos", [
    "Authorization: Bearer {$adminToken}",
], [
    'nombre'      => "Bandeja Paisa Test {$timestamp}",
    'descripcion'  => 'Arroz, frijoles, carne molida, chicharrón, huevo, tajada, arepa y aguacate.',
    'precio'       => 12500,
    'categoria_id' => 1,
    'disponible'   => true,
    'momento'      => 'almuerzo',
]);
assert_test($newPlatillo['status'] === 201, 'Platillo creado con 201 Created');
$platilloId = $newPlatillo['body']['data']['id'] ?? null;
assert_test($platilloId !== null, 'Platillo devuelve su ID para seguimiento');
echo "    → Platillo creado: ID={$platilloId}, Nombre=Bandeja Paisa Test {$timestamp}\n";

// 2.2 Verificar que ese platillo aparece en la lista pública de platillos
sub_header('2.2 Verificar que el platillo aparece en GET /api/platillos');
$allPlatillos = httpRequest('GET', "{$BASE_URL}/platillos");
assert_test($allPlatillos['status'] === 200, 'GET /api/platillos responde 200');
$found = false;
if (isset($allPlatillos['body']['data']) && is_array($allPlatillos['body']['data'])) {
    foreach ($allPlatillos['body']['data'] as $p) {
        if (($p['id'] ?? 0) == $platilloId) {
            $found = true;
            break;
        }
    }
}
assert_test($found, "Platillo ID={$platilloId} visible en lista pública (Móvil y Web pueden verlo)");

// 2.3 Admin ACTUALIZA el precio del platillo
sub_header('2.3 Admin actualiza platillo — PUT /api/platillos/{id}');
if ($platilloId) {
    $updatePlatillo = httpRequest('PUT', "{$BASE_URL}/platillos/{$platilloId}", [
        "Authorization: Bearer {$adminToken}",
    ], [
        'nombre' => "Bandeja Paisa Editada {$timestamp}",
        'precio' => 14000,
    ]);
    assert_test($updatePlatillo['status'] === 200, 'Platillo actualizado con 200 OK');

    // Verificar cambio reflejado en GET público
    $checkUpdate = httpRequest('GET', "{$BASE_URL}/platillos/{$platilloId}");
    $precioActualizado = $checkUpdate['body']['data']['precio'] ?? $checkUpdate['body']['data']['price'] ?? 0;
    assert_test(
        (float) $precioActualizado == 14000,
        'Precio actualizado visible inmediatamente (bidireccional)',
        "precio={$precioActualizado}"
    );
} else {
    skip_test('Actualizar platillo', 'No se pudo crear platillo previo');
}

// 2.4 Admin TOGGLE disponibilidad (disponible → no disponible)
sub_header('2.4 Admin toggle disponibilidad — PATCH /api/platillos/{id}/disponibilidad');
if ($platilloId) {
    $toggleRes = httpRequest('PATCH', "{$BASE_URL}/platillos/{$platilloId}/disponibilidad", [
        "Authorization: Bearer {$adminToken}",
    ]);
    assert_test($toggleRes['status'] === 200, 'Toggle disponibilidad responde 200');
    $newDisp = $toggleRes['body']['disponible'] ?? null;
    assert_test($newDisp === false, 'Platillo ahora NO disponible tras toggle');

    // Verificar reflejado en endpoint público
    $checkDisp = httpRequest('GET', "{$BASE_URL}/platillos/{$platilloId}");
    assert_test(
        ($checkDisp['body']['data']['disponible'] ?? true) === false,
        'Estado "no disponible" reflejado en Móvil/Web (GET público)'
    );

    // Toggle de vuelta para dejarlo disponible
    httpRequest('PATCH', "{$BASE_URL}/platillos/{$platilloId}/disponibilidad", [
        "Authorization: Bearer {$adminToken}",
    ]);
} else {
    skip_test('Toggle disponibilidad', 'Sin platillo previo');
}

// ═══════════════════════════════════════════
// MÓDULO 3 — VISIBILIDAD PARA USUARIOS
// ═══════════════════════════════════════════
module_header('MÓDULO 3 — Visibilidad de Platillos (Web y Móvil)');

// 3.1 Categorías visibles para todos
sub_header('3.1 GET /api/categorias (público)');
$cats = httpRequest('GET', "{$BASE_URL}/categorias");
assert_test($cats['status'] === 200, 'Categorías devueltas con 200 OK');
$catCount = count($cats['body']['data'] ?? []);
assert_test($catCount >= 1, "Hay {$catCount} categorías disponibles");

// 3.2 Platillos por categoría (filtro)
sub_header('3.2 GET /api/platillos?categoria=1 (filtro por categoría)');
$filteredP = httpRequest('GET', "{$BASE_URL}/platillos?categoria=1");
assert_test($filteredP['status'] === 200, 'Filtro por categoría responde 200');
$filteredCount = count($filteredP['body']['data'] ?? []);
assert_test($filteredCount >= 1, "Hay {$filteredCount} platillos en categoría 1");

// 3.3 Formato compatible Móvil (campos name, price, image, category)
sub_header('3.3 Formato compatible con React Native (campos alias)');
$samplePlatillo = $filteredP['body']['data'][0] ?? [];
assert_test(isset($samplePlatillo['name']), 'Campo "name" presente (alias móvil de "nombre")');
assert_test(isset($samplePlatillo['price']), 'Campo "price" presente (alias móvil de "precio")');
assert_test(isset($samplePlatillo['category']), 'Campo "category" presente (alias móvil de "categoria")');
assert_test(isset($samplePlatillo['description']), 'Campo "description" presente (alias móvil de "descripcion")');

// ═══════════════════════════════════════════
// MÓDULO 4 — PEDIDOS (CREACIÓN Y VISIBILIDAD)
// ═══════════════════════════════════════════
module_header('MÓDULO 4 — Pedidos: Creación (Móvil) y Visibilidad (Web y Móvil)');

// 4.1 Beneficiario crea pedido desde Móvil
sub_header('4.1 Beneficiario crea pedido — POST /api/pedidos');
$crearPedido = httpRequest('POST', "{$BASE_URL}/pedidos", [
    "Authorization: Bearer {$benefToken}",
], [
    'items' => [
        ['platillo_id' => 1, 'cantidad' => 2, 'precio' => 2500],
        ['platillo_id' => 2, 'cantidad' => 1, 'precio' => 3500],
    ],
    'total' => 8500,
]);
assert_test($crearPedido['status'] === 201, 'Pedido creado con 201 Created');
$pedidoId = $crearPedido['body']['data']['id'] ?? null;
assert_test($pedidoId !== null, "Pedido creado con ID={$pedidoId}");
$estadoPedido = $crearPedido['body']['data']['estado'] ?? '';
assert_test($estadoPedido === 'pendiente', 'Estado inicial es "pendiente"');
echo "    → Pedido ID={$pedidoId}, Total={$crearPedido['body']['data']['total']}, Estado={$estadoPedido}\n";

// 4.2 Verificar que el beneficiario puede ver SU pedido desde la app Móvil
sub_header('4.2 Beneficiario consulta sus pedidos — GET /api/pedidos/me');
$misPedidos = httpRequest('GET', "{$BASE_URL}/pedidos/me", [
    "Authorization: Bearer {$benefToken}",
]);
assert_test($misPedidos['status'] === 200, 'GET /api/pedidos/me responde 200');
$pedidosData = $misPedidos['body']['data'] ?? [];
assert_test(count($pedidosData) >= 1, 'Beneficiario tiene al menos 1 pedido');
$pedidoEncontrado = false;
foreach ($pedidosData as $ped) {
    if (($ped['id'] ?? 0) == $pedidoId) {
        $pedidoEncontrado = true;
        break;
    }
}
assert_test($pedidoEncontrado, "Pedido ID={$pedidoId} visible en historial del beneficiario (Móvil)");

// 4.3 Admin puede ver el pedido desde el panel de administración (Web)
sub_header('4.3 Admin consulta bandeja de pedidos — GET /api/admin/pedidos');
$adminPedidos = httpRequest('GET', "{$BASE_URL}/admin/pedidos", [
    "Authorization: Bearer {$adminToken}",
]);
assert_test($adminPedidos['status'] === 200, 'Admin puede ver bandeja de pedidos (200)');

// 4.4 Consultar status del pedido (endpoint público para polling móvil)
sub_header('4.4 Polling de status — GET /api/pedidos/{id}/status');
if ($pedidoId) {
    $statusRes = httpRequest('GET', "{$BASE_URL}/pedidos/{$pedidoId}/status");
    assert_test($statusRes['status'] === 200, 'GET /api/pedidos/{id}/status responde 200');
    $estadoActual = $statusRes['body']['estado'] ?? '';
    assert_test($estadoActual === 'pendiente', "Estado del pedido es 'pendiente' (como lo creó el usuario)");
    assert_test(
        isset($statusRes['body']['estado_label']),
        'Incluye etiqueta legible "estado_label" para la UI móvil'
    );
}

// ═══════════════════════════════════════════
// MÓDULO 5 — CAMBIO DE ESTADO POR ADMIN
// ═══════════════════════════════════════════
module_header('MÓDULO 5 — Admin cambia estado de pedido (bidireccional)');

sub_header('5.1 Admin cambia pedido a "en_preparacion"');
if ($pedidoId) {
    $cambio1 = httpRequest('PATCH', "{$BASE_URL}/pedidos/{$pedidoId}/estado", [
        "Authorization: Bearer {$adminToken}",
    ], [
        'estado' => 'en_preparacion',
    ]);
    assert_test($cambio1['status'] === 200, 'Admin cambió estado a "en_preparacion" (200)');

    // 5.2 Verificar que el Móvil ve el cambio inmediato
    sub_header('5.2 Verificar cambio visible desde Móvil (GET status)');
    $statusAfter = httpRequest('GET', "{$BASE_URL}/pedidos/{$pedidoId}/status");
    $estadoMobile = $statusAfter['body']['estado'] ?? '';
    assert_test(
        $estadoMobile === 'en_preparacion' || $estadoMobile === 'preparacion',
        'Móvil ve estado "en_preparacion" / "preparacion" inmediatamente',
        "estado={$estadoMobile}"
    );
    echo "    → Estado en Móvil: {$estadoMobile} (" . ($statusAfter['body']['estado_label'] ?? '') . ")\n";

    // 5.3 Admin cambia a "entregado"
    sub_header('5.3 Admin cambia pedido a "entregado"');
    $cambio2 = httpRequest('PATCH', "{$BASE_URL}/pedidos/{$pedidoId}/estado", [
        "Authorization: Bearer {$adminToken}",
    ], [
        'estado' => 'entregado',
    ]);
    assert_test($cambio2['status'] === 200, 'Admin cambió estado a "entregado" (200)');

    // 5.4 Verificar en Móvil
    $statusFinal = httpRequest('GET', "{$BASE_URL}/pedidos/{$pedidoId}/status");
    assert_test(
        ($statusFinal['body']['estado'] ?? '') === 'entregado',
        'Estado "entregado" visible en Móvil',
        "estado=" . ($statusFinal['body']['estado'] ?? 'N/A')
    );

    // 5.5 Verificar en historial del usuario (también refleja el cambio)
    sub_header('5.4 Historial del usuario refleja estado actualizado');
    $historial = httpRequest('GET', "{$BASE_URL}/pedidos/me", [
        "Authorization: Bearer {$benefToken}",
    ]);
    $pedidoHist = null;
    foreach (($historial['body']['data'] ?? []) as $p) {
        if (($p['id'] ?? 0) == $pedidoId) {
            $pedidoHist = $p;
            break;
        }
    }
    if ($pedidoHist) {
        assert_test(
            $pedidoHist['estado'] === 'entregado',
            'En historial del usuario: pedido está "entregado"'
        );
    } else {
        skip_test('Historial refleja cambio', 'Pedido no encontrado en historial');
    }
} else {
    skip_test('Cambio de estado', 'No se creó pedido');
}

// ═══════════════════════════════════════════
// MÓDULO 6 — PERFIL DE USUARIO
// ═══════════════════════════════════════════
module_header('MÓDULO 6 — Perfil de Usuario (Móvil y Web)');

// 6.1 Sin token → 401
sub_header('6.1 GET /api/users/me sin token');
$noAuth = httpRequest('GET', "{$BASE_URL}/users/me");
assert_test($noAuth['status'] === 401, 'Acceso sin token rechazado con 401');

// 6.2 Con token → datos del perfil
sub_header('6.2 GET /api/users/me con token (Móvil)');
$perfil = httpRequest('GET', "{$BASE_URL}/users/me", [
    "Authorization: Bearer {$benefToken}",
]);
assert_test($perfil['status'] === 200, 'Perfil cargado con 200 OK');
assert_test(
    ($perfil['body']['data']['email'] ?? '') === 'carlos.aprendiz@soy.sena.edu.co',
    'Email del perfil coincide con el del login'
);
assert_test(
    !isset($perfil['body']['data']['password']) && !isset($perfil['body']['data']['password_hash']),
    'No expone campo password ni password_hash'
);

// 6.3 Actualizar perfil desde Móvil
sub_header('6.3 PUT /api/users/me (Actualizar nombre desde Móvil)');
$nombreOriginal = $perfil['body']['data']['nombre'] ?? 'Carlos Santiago Aprendiz';
$nuevoNombre = 'Carlos Santiago Editado ' . date('His');
$updPerfil = httpRequest('PUT', "{$BASE_URL}/users/me", [
    "Authorization: Bearer {$benefToken}",
], [
    'nombre' => $nuevoNombre,
]);
assert_test($updPerfil['status'] === 200, 'Perfil actualizado con 200 OK');
assert_test(
    ($updPerfil['body']['data']['nombre'] ?? '') === $nuevoNombre,
    'Nombre actualizado correctamente',
    "nombre=" . ($updPerfil['body']['data']['nombre'] ?? '')
);

// 6.4 Verificar que el cambio persiste (re-lectura del perfil)
sub_header('6.4 Verificar persistencia del cambio');
$rePerfil = httpRequest('GET', "{$BASE_URL}/users/me", [
    "Authorization: Bearer {$benefToken}",
]);
assert_test(
    ($rePerfil['body']['data']['nombre'] ?? '') === $nuevoNombre,
    'Nombre persiste en la BD tras re-lectura'
);

// ═══════════════════════════════════════════
// MÓDULO 7 — BENEFICIARIOS Y CANJES QR
// ═══════════════════════════════════════════
module_header('MÓDULO 7 — Beneficiarios SENA y Canjes QR');

// 7.1 Admin consulta canjes del usuario
sub_header('7.1 Beneficiario consulta sus canjes — GET /api/canjes/me');
$canjes = httpRequest('GET', "{$BASE_URL}/canjes/me", [
    "Authorization: Bearer {$benefToken}",
]);
assert_test($canjes['status'] === 200, 'GET /api/canjes/me responde 200');

// 7.2 Validar QR como admin — sin código válido
sub_header('7.2 Validación de QR inválido por Admin');
$qrInvalido = httpRequest('POST', "{$BASE_URL}/canje/validar", [
    "Authorization: Bearer {$adminToken}",
], [
    'codigo_qr' => 'FP-QR-NOEXISTE-999999',
]);
assert_test(
    $qrInvalido['status'] === 404 || $qrInvalido['status'] === 400,
    'QR inválido rechazado correctamente (404/400)'
);

// ═══════════════════════════════════════════
// MÓDULO 8 — SEGURIDAD Y VALIDACIÓN
// ═══════════════════════════════════════════
module_header('MÓDULO 8 — Seguridad: acceso no autorizado');

// 8.1 Crear platillo sin ser admin
sub_header('8.1 Usuario no-admin intenta crear platillo');
$noAdmin = httpRequest('POST', "{$BASE_URL}/platillos", [
    "Authorization: Bearer {$benefToken}",
], [
    'nombre' => 'Platillo Hacker',
    'precio' => 999,
]);
assert_test($noAdmin['status'] === 403, 'No-admin rechazado con 403 al crear platillo');

// 8.2 Crear pedido sin token
sub_header('8.2 Crear pedido sin token');
$noAuthPedido = httpRequest('POST', "{$BASE_URL}/pedidos", [], [
    'items' => [['platillo_id' => 1, 'cantidad' => 1]],
]);
assert_test($noAuthPedido['status'] === 401, 'Crear pedido sin token rechazado con 401');

// 8.3 Cambiar estado sin ser admin
sub_header('8.3 Usuario no-admin intenta cambiar estado de pedido a "entregado"');
if ($pedidoId) {
    $noAdminEstado = httpRequest('PATCH', "{$BASE_URL}/pedidos/{$pedidoId}/estado", [
        "Authorization: Bearer {$benefToken}",
    ], [
        'estado' => 'cancelado',
    ]);
    // Ya está entregado, el beneficiario no puede cancelar un pedido entregado
    assert_test(
        $noAdminEstado['status'] === 403,
        'Beneficiario no puede cambiar estado de pedido ya entregado (403)'
    );
}

// 8.4 Eliminar platillo sin ser admin
sub_header('8.4 Usuario no-admin intenta eliminar platillo');
if ($platilloId) {
    $noAdminDel = httpRequest('DELETE', "{$BASE_URL}/platillos/{$platilloId}", [
        "Authorization: Bearer {$benefToken}",
    ]);
    assert_test($noAdminDel['status'] === 403, 'No-admin rechazado al eliminar platillo (403)');
}

// ═══════════════════════════════════════════
// LIMPIEZA — Eliminar platillo de prueba
// ═══════════════════════════════════════════
module_header('LIMPIEZA — Eliminando datos de prueba');
if ($platilloId) {
    $delPlatillo = httpRequest('DELETE', "{$BASE_URL}/platillos/{$platilloId}", [
        "Authorization: Bearer {$adminToken}",
    ]);
    assert_test($delPlatillo['status'] === 200, "Platillo de prueba ID={$platilloId} eliminado");

    // Verificar que ya no aparece
    $checkDel = httpRequest('GET', "{$BASE_URL}/platillos/{$platilloId}");
    assert_test($checkDel['status'] === 404, 'Platillo eliminado no aparece en GET (404)');
}

// Restaurar el nombre original del usuario demo modificado en el módulo 6.
if (!empty($benefToken) && !empty($nombreOriginal)) {
    $restaurar = httpRequest('PUT', "{$BASE_URL}/users/me", [
        "Authorization: Bearer {$benefToken}",
    ], ['nombre' => $nombreOriginal]);

    assert_test(
        $restaurar['status'] === 200,
        "Nombre del usuario demo restaurado a \"{$nombreOriginal}\"",
        'HTTP ' . $restaurar['status']
    );
}

// Eliminar el pedido de prueba, sus notificaciones y restaurar el stock.
if (!empty($pedidoId)) {
    try {
        $envPath = dirname(__DIR__) . '/.env';
        $env = file_exists($envPath) ? parse_ini_file($envPath, false, INI_SCANNER_RAW) : [];
        foreach (['DB_HOST', 'DB_PORT', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD'] as $clave) {
            if (isset($env[$clave])) {
                $env[$clave] = trim($env[$clave], "\"'");
            }
        }
        $pdo = new PDO(
            sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                $env['DB_HOST'] ?? '127.0.0.1',
                $env['DB_PORT'] ?? '3306',
                $env['DB_DATABASE'] ?? 'foodpass_v2_db'
            ),
            $env['DB_USERNAME'] ?? 'root',
            $env['DB_PASSWORD'] ?? '',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $stmt = $pdo->prepare('SELECT platillo_id, cantidad FROM detalle_pedidos WHERE pedido_id = ?');
        $stmt->execute([$pedidoId]);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $detalle) {
            $pdo->prepare('UPDATE platillos SET stock = stock + ? WHERE id = ? AND stock IS NOT NULL')
                ->execute([(int) $detalle['cantidad'], (int) $detalle['platillo_id']]);
        }

        $pdo->prepare('DELETE FROM detalle_pedidos WHERE pedido_id = ?')->execute([$pedidoId]);
        $pdo->prepare('DELETE FROM pedidos WHERE id = ?')->execute([$pedidoId]);
        $pdo->prepare('DELETE FROM notificaciones WHERE titulo LIKE ? OR mensaje LIKE ?')
            ->execute(["%FP-{$pedidoId}%", "%FP-{$pedidoId}%"]);

        assert_test(true, "Pedido de prueba ID={$pedidoId} eliminado, notificaciones limpiadas y stock restaurado");
    } catch (Throwable $e) {
        assert_test(false, 'Limpieza del pedido de prueba', $e->getMessage());
    }
}

// ═══════════════════════════════════════════
// RESUMEN FINAL
// ═══════════════════════════════════════════
echo "\n" . str_repeat('█', 70) . "\n";
echo "  RESUMEN DE PRUEBAS DE INTEGRACIÓN\n";
echo str_repeat('█', 70) . "\n\n";
echo "  Total de Pruebas: " . ($totalPassed + $totalFailed + $totalSkipped) . "\n";
echo "  ✅ Pasadas:  {$totalPassed}\n";
echo "  ❌ Fallidas:  {$totalFailed}\n";
echo "  ⏭️  Omitidas: {$totalSkipped}\n\n";

if ($totalFailed === 0) {
    echo "  🎉 ¡TODAS LAS PRUEBAS PASARON EXITOSAMENTE!\n";
    echo "     La integración Web ↔ API ↔ Móvil es completamente funcional.\n";
    echo "     Los cambios del Admin se reflejan bidireccionalemnte en ambas partes.\n";
} else {
    echo "  ⚠️  Hay {$totalFailed} prueba(s) fallida(s). Revisar los detalles arriba.\n";
}

echo "\n  Plataformas verificadas:\n";
echo "    • WEB  (Laravel/Blade)  — Cambios del admin reflejados en la API\n";
echo "    • API  (/api/*)         — Punto central de verdad (misma BD)\n";
echo "    • MÓVIL (React Native)  — Consume la misma API, ve cambios en tiempo real\n";
echo "\n" . str_repeat('═', 70) . "\n\n";

// Guardar resultados en JSON para evidencia
$resultFile = __DIR__ . '/resultados_integracion_' . date('Ymd_His') . '.json';
file_put_contents($resultFile, json_encode([
    'fecha'       => date('Y-m-d H:i:s'),
    'servidor'    => $BASE_URL,
    'total'       => $totalPassed + $totalFailed + $totalSkipped,
    'pasadas'     => $totalPassed,
    'fallidas'    => $totalFailed,
    'omitidas'    => $totalSkipped,
    'resultado'   => $totalFailed === 0 ? 'ÉXITO' : 'HAY FALLOS',
    'pruebas'     => $testResults,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "  📄 Resultados guardados en: {$resultFile}\n\n";

exit($totalFailed > 0 ? 1 : 0);
