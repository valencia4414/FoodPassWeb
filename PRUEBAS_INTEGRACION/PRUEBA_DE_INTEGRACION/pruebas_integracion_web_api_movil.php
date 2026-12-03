<?php
/**
 * ============================================================================
 * FoodPass — Pruebas de Integración Bidireccional Web ↔ API ↔ Móvil
 * ============================================================================
 *
 * Ejecuta acciones reales por HTTP:
 *   - Web (Laravel/Blade) con sesión y CSRF.
 *   - API REST con Bearer Token.
 *   - Base de datos MySQL compartida.
 *
 * Comprueba que los cambios hechos por el administrador desde Web o desde la
 * App Móvil se reflejen en la otra plataforma y en las notificaciones del
 * usuario final. Al terminar elimina todos los datos de prueba.
 *
 * Uso:
 *   php PRUEBA_DE_INTEGRACION/pruebas_integracion_web_api_movil.php
 */

date_default_timezone_set('America/Bogota');

const BASE_URL = 'http://127.0.0.1:8000';
const DB_HOST  = '127.0.0.1';
const DB_PORT  = '3306';
const DB_NAME  = 'foodpass_v2_db';
const DB_USER  = 'root';
const DB_PASS  = 'root';

$inicio      = microtime(true);
$stamp       = date('YmdHis');
$resultados  = [];
$totalPass   = 0;
$totalFail   = 0;
$totalSkip   = 0;
$cookieFile  = sys_get_temp_dir() . DIRECTORY_SEPARATOR . "foodpass_qa_cookies_{$stamp}.txt";
$webToken    = null;
$adminToken  = null;
$pdo         = null;
$cleanupDone = false;

$userAEmail  = "qa.a.{$stamp}@foodpass.test";
$userBEmail  = "qa.b.{$stamp}@foodpass.test";
$userAPass   = 'QaTest123!';
$userBPass   = 'QaTest123!';
$userIdA     = null;
$userIdB     = null;
$tokenA      = null;
$tokenB      = null;
$dishApiId   = null;
$dishWebId   = null;
$orderId     = null;
$benefAId    = null;
$benefBId    = null;
$expiredCode = null;
$dishPedidoId       = null;
$baselineStockPedido = null;
$baselineDispPedido  = null;
$baselineMaxNotif   = null;

/* ---------------------------------------------------------------------------
 * Utilidades de consola
 * ------------------------------------------------------------------------- */
function linea(string $char = '='): void
{
    echo str_repeat($char, 78) . PHP_EOL;
}

function modulo(string $titulo): void
{
    echo PHP_EOL;
    linea();
    echo '  ' . $titulo . PHP_EOL;
    linea();
}

function sub(string $titulo): void
{
    echo PHP_EOL . '  -- ' . $titulo . ' --' . PHP_EOL;
}

function test(string $nombre, bool $ok, string $detalle = '', string $tipo = 'Integración'): void
{
    global $resultados, $totalPass, $totalFail;

    if ($ok) {
        $totalPass++;
        echo "  [PASS] {$nombre}" . ($detalle !== '' ? "  ({$detalle})" : '') . PHP_EOL;
    } else {
        $totalFail++;
        echo "  [FAIL] {$nombre}" . ($detalle !== '' ? "  ({$detalle})" : '') . PHP_EOL;
    }

    $resultados[] = [
        'status' => $ok ? 'PASS' : 'FAIL',
        'tipo'   => $tipo,
        'name'   => $nombre,
        'detail' => $detalle,
    ];
}

function omitir(string $nombre, string $motivo, string $tipo = 'Integración'): void
{
    global $resultados, $totalSkip;
    $totalSkip++;
    echo "  [SKIP] {$nombre}  ({$motivo})" . PHP_EOL;
    $resultados[] = [
        'status' => 'SKIP',
        'tipo'   => $tipo,
        'name'   => $nombre,
        'detail' => $motivo,
    ];
}

/* ---------------------------------------------------------------------------
 * Cliente HTTP
 * ------------------------------------------------------------------------- */
function http(
    string $method,
    string $url,
    array $headers = [],
    $body = null,
    bool $form = false,
    bool $follow = false
): array {
    global $cookieFile;

    $ch = curl_init($url);
    $options = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_FOLLOWLOCATION => $follow,
        CURLOPT_COOKIEJAR      => $cookieFile,
        CURLOPT_COOKIEFILE     => $cookieFile,
        CURLOPT_HTTPHEADER     => array_merge(['Accept: text/html,application/json'], $headers),
    ];

    if ($form) {
        $options[CURLOPT_HTTPHEADER][] = 'Content-Type: application/x-www-form-urlencoded';
        if (is_array($body)) {
            $options[CURLOPT_POSTFIELDS] = http_build_query($body);
        }
    } elseif ($body !== null) {
        $options[CURLOPT_HTTPHEADER][] = 'Content-Type: application/json';
        $options[CURLOPT_POSTFIELDS] = json_encode($body);
    }

    curl_setopt_array($ch, $options);
    $raw   = curl_exec($ch);
    $code  = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    $final = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
    curl_close($ch);

    return [
        'status' => $code,
        'body'   => json_decode((string) $raw, true),
        'raw'    => (string) $raw,
        'error'  => $error,
        'url'    => $final,
    ];
}

function api(string $method, string $path, ?string $token = null, ?array $body = null): array
{
    $headers = ['Accept: application/json'];
    if ($token) {
        $headers[] = "Authorization: Bearer {$token}";
    }
    return http($method, BASE_URL . '/api' . $path, $headers, $body);
}

function web(string $method, string $path, ?array $data = null): array
{
    global $webToken;

    if ($data === null) {
        if (in_array(strtoupper($method), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            $data = [];
        } else {
            return http($method, BASE_URL . $path);
        }
    }

    $data['_token'] = $webToken;
    return http('POST', BASE_URL . $path, [], $data, true);
}

function extraerCsrf(string $html): ?string
{
    if (preg_match('/name="_token"\s+value="([^"]+)"/', $html, $m)) {
        return html_entity_decode($m[1], ENT_QUOTES, 'UTF-8');
    }
    if (preg_match('/name="csrf-token"\s+content="([^"]+)"/', $html, $m)) {
        return html_entity_decode($m[1], ENT_QUOTES, 'UTF-8');
    }
    return null;
}

function contiene(string $html, string $texto): bool
{
    return $texto !== '' && strpos($html, $texto) !== false;
}

function b64urlDecode(string $value): string
{
    $value = strtr($value, '-_', '+/');
    $value .= str_repeat('=', (4 - strlen($value) % 4) % 4);
    return (string) base64_decode($value, true);
}

function b64urlEncode(string $value): string
{
    return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
}

/* ---------------------------------------------------------------------------
 * Base de datos
 * ------------------------------------------------------------------------- */
function db(): PDO
{
    global $pdo;
    if (!$pdo) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}

function dbValor(string $sql, array $params = [])
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

/* ---------------------------------------------------------------------------
 * Limpieza garantizada (también ante errores)
 * ------------------------------------------------------------------------- */
function limpiar(): void
{
    global $cleanupDone, $userIdA, $userIdB, $dishApiId, $dishWebId, $orderId,
           $benefAId, $benefBId, $expiredCode, $dishPedidoId,
           $baselineStockPedido, $baselineDispPedido,
           $userAEmail, $userBEmail, $adminToken, $cookieFile;

    if ($cleanupDone) {
        return;
    }
    $cleanupDone = true;

    try {
        $db = db();

        foreach ([$userIdA, $userIdB] as $uid) {
            if (!$uid) {
                continue;
            }

            $db->prepare('DELETE FROM canjes WHERE usuario_id = ?')->execute([$uid]);
            $db->prepare('DELETE FROM qr_tokens WHERE usuario_id = ?')->execute([$uid]);
            $db->prepare('DELETE FROM notificaciones WHERE usuario_id = ?')->execute([$uid]);
            $db->prepare('DELETE FROM push_tokens WHERE usuario_id = ?')->execute([$uid]);
            $db->prepare('DELETE FROM sesiones_activas WHERE usuario_id = ?')->execute([$uid]);
            $db->prepare('DELETE FROM historial_inicios WHERE usuario_id = ?')->execute([$uid]);

            $pedidos = $db->prepare('SELECT id FROM pedidos WHERE usuario_id = ?');
            $pedidos->execute([$uid]);
            foreach ($pedidos->fetchAll(PDO::FETCH_COLUMN) as $pid) {
                $db->prepare('DELETE FROM detalle_pedidos WHERE pedido_id = ?')->execute([$pid]);
                $db->prepare('DELETE FROM pedidos WHERE id = ?')->execute([$pid]);
            }

            $db->prepare('DELETE FROM beneficiarios_sena WHERE email = ?')->execute([
                $uid === $userIdA ? $userAEmail : $userBEmail,
            ]);
            $db->prepare('DELETE FROM rol_usuario WHERE usuario_id = ?')->execute([$uid]);
            $db->prepare('DELETE FROM usuarios WHERE id = ?')->execute([$uid]);
        }

        if ($expiredCode) {
            $db->prepare('DELETE FROM canjes WHERE codigo_qr = ?')->execute([$expiredCode]);
        }

        if ($dishApiId) {
            $db->prepare('DELETE FROM platillos WHERE id = ?')->execute([$dishApiId]);
        }
        if ($dishWebId) {
            $db->prepare('DELETE FROM platillos WHERE id = ?')->execute([$dishWebId]);
        }

        if ($dishPedidoId !== null) {
            $db->prepare('UPDATE platillos SET stock = ?, disponible = ? WHERE id = ?')
               ->execute([$baselineStockPedido, $baselineDispPedido, $dishPedidoId]);
        }

        $db->prepare("DELETE FROM audit_logs WHERE descripcion LIKE ? OR descripcion LIKE ?")
           ->execute(['%' . $userAEmail . '%', '%' . $userBEmail . '%']);

        // Restaura el nombre del usuario demo si una prueba anterior lo modificó.
        $db->prepare("UPDATE usuarios SET nombre = 'Carlos Santiago Aprendiz' WHERE email = ? AND nombre LIKE 'Carlos Santiago Editado%'")
           ->execute(['carlos.aprendiz@soy.sena.edu.co']);

        echo PHP_EOL . '  Limpieza completada: datos de prueba eliminados y stock restaurado.' . PHP_EOL;
    } catch (\Throwable $e) {
        echo PHP_EOL . '  [AVISO] Limpieza incompleta: ' . $e->getMessage() . PHP_EOL;
    }

    if (is_file($cookieFile)) {
        @unlink($cookieFile);
    }
}

register_shutdown_function('limpiar');

/* ===========================================================================
 * INICIO
 * ========================================================================= */
echo PHP_EOL;
linea('*');
echo '  FOODPASS — PRUEBAS DE INTEGRACIÓN BIDIRECCIONAL WEB / API / MÓVIL' . PHP_EOL;
echo '  Fecha: ' . date('Y-m-d H:i:s') . PHP_EOL;
echo '  Servidor: ' . BASE_URL . PHP_EOL;
linea('*');

try {
    $db = db();
} catch (\Throwable $e) {
    fwrite(STDERR, 'No se pudo conectar a MySQL: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$baselineMaxNotif = (int) dbValor('SELECT COALESCE(MAX(id), 0) FROM notificaciones');
$pedidoDish = db()->query("SELECT id, stock, disponible FROM platillos WHERE disponible = 1 AND (stock IS NULL OR stock >= 3) ORDER BY id LIMIT 1")->fetch();
if (!$pedidoDish) {
    fwrite(STDERR, 'No hay platillos disponibles con stock suficiente para ejecutar las pruebas.' . PHP_EOL);
    exit(1);
}
$dishPedidoId        = (int) $pedidoDish['id'];
$baselineStockPedido = $pedidoDish['stock'];
$baselineDispPedido  = (int) $pedidoDish['disponible'];

/* ===========================================================================
 * MÓDULO 0 — Entorno y autenticación
 * ========================================================================= */
modulo('MÓDULO 0 — Entorno unificado y autenticación');

$health = api('GET', '/system/health');
test(
    'Healthcheck del API responde 200',
    $health['status'] === 200,
    'HTTP ' . $health['status'],
    'API / Humo'
);
test(
    'Web y Móvil apuntan a la misma base de datos',
    ($health['body']['database'] ?? '') === DB_NAME,
    'database=' . ($health['body']['database'] ?? '?'),
    'Compatibilidad BD'
);
test(
    'Esquema unificado sin tablas/columnas faltantes',
    ($health['body']['estado'] ?? '') === 'ok' && empty($health['body']['faltantes']),
    'faltantes=' . json_encode($health['body']['faltantes'] ?? []),
    'Compatibilidad BD'
);

// Login API administrador
$adminLogin = api('POST', '/auth/login', null, ['email' => 'admin@foodpass.com', 'password' => 'password123']);
$adminToken = $adminLogin['body']['token'] ?? null;
test('Login API del administrador devuelve token', $adminLogin['status'] === 200 && !empty($adminToken), 'HTTP ' . $adminLogin['status'], 'API / Autenticación');

// Login Web administrador con CSRF y cookies
$loginPage = http('GET', BASE_URL . '/login');
$csrfLogin = extraerCsrf($loginPage['raw']);
test('Formulario de login Web carga token CSRF', $loginPage['status'] === 200 && !empty($csrfLogin), 'HTTP ' . $loginPage['status'], 'Web / Autenticación');

$loginPost = http('POST', BASE_URL . '/login', [], [
    'email'    => 'admin@foodpass.com',
    'password' => 'password123',
    '_token'   => $csrfLogin,
], true);
test('Login Web del administrador redirige al panel', $loginPost['status'] === 302, 'HTTP ' . $loginPost['status'], 'Web / Autenticación');

$adminPlatillosPage = http('GET', BASE_URL . '/admin/platillos');
$webToken = extraerCsrf($adminPlatillosPage['raw']);
test('Panel Web del administrador accesible con sesión', $adminPlatillosPage['status'] === 200 && !empty($webToken), 'HTTP ' . $adminPlatillosPage['status'], 'Web / Autenticación');

// Registro de usuarios de prueba
$regA = api('POST', '/auth/register', null, [
    'nombre'    => "QA Integracion A {$stamp}",
    'email'     => $userAEmail,
    'password'  => $userAPass,
    'documento' => 'QA' . substr($stamp, -8) . 'A',
]);
$userIdA = $regA['body']['user']['id'] ?? null;
$tokenA  = $regA['body']['token'] ?? null;
test('Registro de usuario de prueba A', $regA['status'] === 201 && $userIdA && $tokenA, 'HTTP ' . $regA['status'] . ' id=' . ($userIdA ?? '?'), 'API / Autenticación');

$regB = api('POST', '/auth/register', null, [
    'nombre'    => "QA Integracion B {$stamp}",
    'email'     => $userBEmail,
    'password'  => $userBPass,
    'documento' => 'QA' . substr($stamp, -8) . 'B',
]);
$userIdB = $regB['body']['user']['id'] ?? null;
$tokenB  = $regB['body']['token'] ?? null;
test('Registro de usuario de prueba B', $regB['status'] === 201 && $userIdB && $tokenB, 'HTTP ' . $regB['status'] . ' id=' . ($userIdB ?? '?'), 'API / Autenticación');

/* ===========================================================================
 * MÓDULO 1 — Admin crea/edita platillo desde el API → Web
 * ========================================================================= */
modulo('MÓDULO 1 — El admin crea y edita un platillo desde el API; la Web lo refleja');

$dishApiName = "[QA-API] Plato {$stamp}";
$crearDishApi = api('POST', '/platillos', $adminToken, [
    'nombre'       => $dishApiName,
    'descripcion'  => 'Platillo creado desde el API para prueba bidireccional.',
    'precio'       => 7777,
    'categoria_id' => 1,
    'disponible'   => true,
    'stock'        => 5,
    'momento'      => 'almuerzo',
]);
$dishApiId = $crearDishApi['body']['data']['id'] ?? null;
test('API crea platillo (HTTP 201)', $crearDishApi['status'] === 201 && $dishApiId, 'HTTP ' . $crearDishApi['status'] . ' id=' . ($dishApiId ?? '?'), 'API → Web');

$menuWeb = http('GET', BASE_URL . '/menu-digital');
test('Menú Web muestra el platillo creado desde el API', $menuWeb['status'] === 200 && contiene($menuWeb['raw'], $dishApiName), 'HTTP ' . $menuWeb['status'], 'API → Web');

$adminDishPage = http('GET', BASE_URL . '/admin/platillos');
test('Panel admin Web lista el platillo creado desde el API', contiene($adminDishPage['raw'], $dishApiName), 'HTTP ' . $adminDishPage['status'], 'API → Web');

$toggleApi = api('PATCH', "/platillos/{$dishApiId}/disponibilidad", $adminToken);
test('API marca el platillo como agotado', $toggleApi['status'] === 200 && ($toggleApi['body']['disponible'] ?? true) === false, 'HTTP ' . $toggleApi['status'], 'API → Web');

$adminAgotados = http('GET', BASE_URL . '/admin/platillos?disponible=0');
test('Panel admin Web lo muestra en agotados', contiene($adminAgotados['raw'], $dishApiName), 'HTTP ' . $adminAgotados['status'], 'API → Web');

api('PATCH', "/platillos/{$dishApiId}/disponibilidad", $adminToken);

/* ===========================================================================
 * MÓDULO 2 — Admin crea/edita platillo desde la Web → API/Móvil
 * ========================================================================= */
modulo('MÓDULO 2 — El admin crea y edita un platillo desde la Web; el API/Móvil lo refleja');

$dishWebName = "[QA-WEB] Plato {$stamp}";
$crearDishWeb = web('POST', '/admin/platillos', [
    'nombre'         => $dishWebName,
    'descripcion'    => 'Platillo creado desde el panel Web para prueba bidireccional.',
    'precio'         => 8888,
    'categoria'      => 'plato_fuerte',
    'restaurante_id' => 1,
    'ingredientes'   => 'Arroz, proteina, ensalada',
    'disponible'     => '1',
    'stock'          => 4,
]);
$dishWebId = (int) dbValor('SELECT id FROM platillos WHERE nombre = ?', [$dishWebName]);
test('Web crea platillo y redirige al listado', $crearDishWeb['status'] === 302 && $dishWebId > 0, 'HTTP ' . $crearDishWeb['status'] . ' id=' . $dishWebId, 'Web → API');

$dishWebApi = api('GET', "/platillos/{$dishWebId}");
test('API/Móvil lee el platillo creado desde la Web', $dishWebApi['status'] === 200 && ($dishWebApi['body']['data']['nombre'] ?? '') === $dishWebName, 'HTTP ' . $dishWebApi['status'], 'Web → API');
test('API recibe el precio correcto de la Web', (float) ($dishWebApi['body']['data']['precio'] ?? 0) === 8888.0, 'precio=' . ($dishWebApi['body']['data']['precio'] ?? '?'), 'Web → API');
test('La Web asigna momento por defecto para el Móvil', ($dishWebApi['body']['data']['momento'] ?? null) === 'almuerzo', 'momento=' . ($dishWebApi['body']['data']['momento'] ?? 'null'), 'Compatibilidad BD');

$editarDishWeb = web('POST', "/admin/platillos/{$dishWebId}", [
    '_method'        => 'PUT',
    'nombre'         => $dishWebName,
    'descripcion'    => 'Precio actualizado desde la Web.',
    'precio'         => 9999,
    'categoria'      => 'plato_fuerte',
    'restaurante_id' => 1,
    'ingredientes'   => 'Arroz, proteina, ensalada',
    'disponible'     => '1',
    'stock'          => 4,
]);
$dishWebEditado = api('GET', "/platillos/{$dishWebId}");
test('Edición Web del precio visible en API/Móvil', $editarDishWeb['status'] === 302 && (float) ($dishWebEditado['body']['data']['precio'] ?? 0) === 9999.0, 'HTTP ' . $editarDishWeb['status'] . ' precio=' . ($dishWebEditado['body']['data']['precio'] ?? '?'), 'Web → API');

$toggleWeb = web('POST', "/admin/platillos/{$dishWebId}/disponibilidad", ['_method' => 'PATCH']);
$dishWebTrasToggle = api('GET', "/platillos/{$dishWebId}");
test('Botón Web de disponibilidad cambia el estado en API', $toggleWeb['status'] === 302 && ($dishWebTrasToggle['body']['data']['disponible'] ?? true) === false, 'HTTP ' . $toggleWeb['status'], 'Web → API');

web('POST', "/admin/platillos/{$dishWebId}/disponibilidad", ['_method' => 'PATCH']);
$menuWeb2 = http('GET', BASE_URL . '/menu-digital');
test('Menú Web refleja el platillo web habilitado', contiene($menuWeb2['raw'], $dishWebName), 'HTTP ' . $menuWeb2['status'], 'Web / UI');

/* ===========================================================================
 * MÓDULO 3 — Pedido creado desde Móvil/API → Web admin → notificación Móvil
 * ========================================================================= */
modulo('MÓDULO 3 — Pedido Móvil/API visible y gestionado desde la Web');

$pedidoMovil = api('POST', '/pedidos', $tokenA, [
    'items'          => [['platillo_id' => $dishPedidoId, 'cantidad' => 2, 'precio' => 1]],
    'total'          => 1,
    'restaurante_id' => 1,
]);
$orderId = $pedidoMovil['body']['data']['id'] ?? null;
$totalPedido = (float) ($pedidoMovil['body']['data']['total'] ?? 0);
$precioRealDish1 = (float) dbValor('SELECT precio FROM platillos WHERE id = ?', [$dishPedidoId]);
test('Móvil/API crea pedido (HTTP 201)', $pedidoMovil['status'] === 201 && $orderId, 'HTTP ' . $pedidoMovil['status'] . ' id=' . ($orderId ?? '?'), 'API / Pedidos');
test('El servidor ignora el precio manipulado y calcula el total real', $totalPedido === $precioRealDish1 * 2, "total={$totalPedido} esperado=" . ($precioRealDish1 * 2), 'Seguridad');

$adminPedidosPage = http('GET', BASE_URL . '/admin/pedidos');
$numeroPedido = '#FP-' . str_pad((string) $orderId, 4, '0', STR_PAD_LEFT);
test('Panel Web del admin muestra el pedido creado en Móvil', contiene($adminPedidosPage['raw'], $numeroPedido), 'buscado=' . $numeroPedido, 'API → Web');

$notifsAntes = (int) dbValor('SELECT COUNT(*) FROM notificaciones WHERE usuario_id = ?', [$userIdA]);

$preparacion = web('POST', "/admin/pedidos/{$orderId}/estado", ['_method' => 'PATCH', 'estado' => 'preparacion']);
$statusPrep = api('GET', "/pedidos/{$orderId}/status");
test('Web cambia el pedido a "preparación"', $preparacion['status'] === 302, 'HTTP ' . $preparacion['status'], 'Web → API');
test('El estado "preparación" se refleja en el polling Móvil', in_array(($statusPrep['body']['estado'] ?? ''), ['preparacion', 'en_preparacion'], true), 'estado=' . ($statusPrep['body']['estado'] ?? '?') . ' label=' . ($statusPrep['body']['estado_label'] ?? '?'), 'Web → API');

$notifPrep = (int) dbValor('SELECT COUNT(*) FROM notificaciones WHERE usuario_id = ? AND tipo = ? AND mensaje LIKE ?', [$userIdA, 'pedido', '%preparaci%']);
test('La Web genera notificación de pedido para el Móvil', $notifPrep > 0, "nuevas=" . max(0, $notifPrep), 'Web → API / Notificaciones');

$entregado = web('POST', "/admin/pedidos/{$orderId}/estado", ['_method' => 'PATCH', 'estado' => 'entregado']);
$statusEntregado = api('GET', "/pedidos/{$orderId}/status");
test('Web cambia el pedido a "entregado"', $entregado['status'] === 302, 'HTTP ' . $entregado['status'], 'Web → API');
test('El estado "entregado" se refleja en el polling Móvil', ($statusEntregado['body']['estado'] ?? '') === 'entregado', 'estado=' . ($statusEntregado['body']['estado'] ?? '?'), 'Web → API');

$notifEntregado = (int) dbValor('SELECT COUNT(*) FROM notificaciones WHERE usuario_id = ? AND tipo = ? AND mensaje LIKE ?', [$userIdA, 'pedido', '%Entregado%']);
test('La Web notifica al usuario que el pedido fue entregado', $notifEntregado > 0, 'notificaciones=' . $notifEntregado, 'Web → API / Notificaciones');

$notifsApi = api('GET', '/notificaciones', $tokenA);
test('El usuario Móvil consulta sus notificaciones por API', $notifsApi['status'] === 200, 'HTTP ' . $notifsApi['status'], 'API / Notificaciones');

$historialA = api('GET', '/pedidos/me', $tokenA);
$historialEstados = array_column($historialA['body']['data'] ?? [], 'estado');
test('El historial Móvil contiene el pedido actualizado', in_array('entregado', $historialEstados, true), 'estados=' . implode(',', $historialEstados), 'API / Pedidos');

/* ===========================================================================
 * MÓDULO 4 — Seguridad del detalle de pedidos
 * ========================================================================= */
modulo('MÓDULO 4 — Seguridad del detalle de pedidos');

$detalleSinToken = api('GET', "/pedidos/{$orderId}");
test('Detalle de pedido sin token es rechazado (401)', $detalleSinToken['status'] === 401, 'HTTP ' . $detalleSinToken['status'], 'Seguridad');

$detalleDueno = api('GET', "/pedidos/{$orderId}", $tokenA);
test('Dueño del pedido consulta su detalle (200)', $detalleDueno['status'] === 200 && ($detalleDueno['body']['data']['id'] ?? null) === $orderId, 'HTTP ' . $detalleDueno['status'], 'API / Pedidos');

$detalleOtro = api('GET', "/pedidos/{$orderId}", $tokenB);
test('Otro usuario no puede ver el pedido ajeno (403)', $detalleOtro['status'] === 403, 'HTTP ' . $detalleOtro['status'], 'Seguridad');

$detalleAdmin = api('GET', "/pedidos/{$orderId}", $adminToken);
test('Administrador consulta cualquier pedido (200)', $detalleAdmin['status'] === 200, 'HTTP ' . $detalleAdmin['status'], 'API / Pedidos');

$noAdminDish = api('POST', '/platillos', $tokenA, [
    'nombre'      => '[QA-HACK] No permitido',
    'precio'      => 1,
    'descripcion' => 'Intento no autorizado',
]);
test('Usuario no-admin no puede crear platillos (403)', $noAdminDish['status'] === 403, 'HTTP ' . $noAdminDish['status'], 'Seguridad');

$pedidoCantidadCero = api('POST', '/pedidos', $tokenA, [
    'items' => [['platillo_id' => $dishPedidoId, 'cantidad' => 0]],
]);
test('Cantidad cero rechazada con 422', $pedidoCantidadCero['status'] === 422, 'HTTP ' . $pedidoCantidadCero['status'], 'Seguridad / Validación');

$pedidoPlatilloInexistente = api('POST', '/pedidos', $tokenA, [
    'items' => [['platillo_id' => 999999, 'cantidad' => 1]],
]);
test('Platillo inexistente rechazado con 422', $pedidoPlatilloInexistente['status'] === 422, 'HTTP ' . $pedidoPlatilloInexistente['status'], 'Seguridad / Validación');

$benefNoAdmin = api('GET', '/admin/beneficiarios', $tokenA);
test('Usuario no-admin no accede a la bandeja de beneficiarios (403)', $benefNoAdmin['status'] === 403, 'HTTP ' . $benefNoAdmin['status'], 'Seguridad');

/* ===========================================================================
 * MÓDULO 5 — Beneficiario creado/toggled desde API → Web y notificaciones
 * ========================================================================= */
modulo('MÓDULO 5 — Beneficiario administrado desde el API y visible en la Web');

$benefNombreA = "QA Beneficiario A {$stamp}";
$crearBenefA = api('POST', '/admin/beneficiarios', $adminToken, [
    'nombre_completo'  => $benefNombreA,
    'email'            => $userAEmail,
    'numero_documento' => 'QA' . substr($stamp, -8) . 'A',
    'activo'           => true,
]);
$benefAId = $crearBenefA['body']['data']['id'] ?? null;
test('API crea beneficiario activo', $crearBenefA['status'] === 201 && $benefAId, 'HTTP ' . $crearBenefA['status'] . ' id=' . ($benefAId ?? '?'), 'API → Web');

$rolBenefA = (int) dbValor('SELECT COUNT(*) FROM rol_usuario WHERE usuario_id = ? AND rol_id = 5', [$userIdA]);
test('El rol beneficiario se asigna al usuario', $rolBenefA > 0, 'rol_usuario=' . $rolBenefA, 'API / Roles');

$benefWebPage = http('GET', BASE_URL . '/admin/beneficiarios?buscar=' . urlencode($userAEmail));
test('Panel Web muestra el beneficiario creado desde el API', contiene($benefWebPage['raw'], $benefNombreA), 'HTTP ' . $benefWebPage['status'], 'API → Web');

$notifBenefA = (int) dbValor('SELECT COUNT(*) FROM notificaciones WHERE usuario_id = ? AND tipo = ?', [$userIdA, 'beneficiario']);
test('El usuario recibe notificación de beneficio activado', $notifBenefA > 0, 'notificaciones=' . $notifBenefA, 'API / Notificaciones');

$toggleBenefA = api('PATCH', "/admin/beneficiarios/{$benefAId}/toggle", $adminToken);
$rolBenefAOff = (int) dbValor('SELECT COUNT(*) FROM rol_usuario WHERE usuario_id = ? AND rol_id = 5', [$userIdA]);
test('API inactiva al beneficiario', $toggleBenefA['status'] === 200 && ($toggleBenefA['body']['activo'] ?? true) === false, 'HTTP ' . $toggleBenefA['status'], 'API → Web');
test('El rol beneficiario se retira al inactivar', $rolBenefAOff === 0, 'rol_usuario=' . $rolBenefAOff, 'API / Roles');

$benefWebInactivo = http('GET', BASE_URL . '/admin/beneficiarios?buscar=' . urlencode($userAEmail) . '&estado=inactivos');
test('Panel Web muestra al beneficiario inactivo', contiene($benefWebInactivo['raw'], $benefNombreA), 'HTTP ' . $benefWebInactivo['status'], 'API → Web');

$toggleBenefWeb = web('POST', "/admin/beneficiarios/{$benefAId}/toggle-activo");
$rolBenefAOn = (int) dbValor('SELECT COUNT(*) FROM rol_usuario WHERE usuario_id = ? AND rol_id = 5', [$userIdA]);
test('Web reactiva al beneficiario', $toggleBenefWeb['status'] === 302 && $rolBenefAOn > 0, 'HTTP ' . $toggleBenefWeb['status'] . ' rol=' . $rolBenefAOn, 'Web → API');

$benefApiList = api('GET', '/admin/beneficiarios', $adminToken);
$benefEnApi = false;
foreach (($benefApiList['body']['data'] ?? $benefApiList['body'] ?? []) as $b) {
    if (($b['email'] ?? '') === $userAEmail && (bool) ($b['activo'] ?? false) === true) {
        $benefEnApi = true;
        break;
    }
}
test('API/Móvil ve al beneficiario reactivado desde la Web', $benefEnApi, 'HTTP ' . $benefApiList['status'], 'Web → API');

$eliminarBenefWeb = web('POST', "/admin/beneficiarios/{$benefAId}", ['_method' => 'DELETE']);
$benefBorrado = (int) dbValor('SELECT COUNT(*) FROM beneficiarios_sena WHERE id = ?', [$benefAId]);
test('Web elimina al beneficiario', $eliminarBenefWeb['status'] === 302 && $benefBorrado === 0, 'HTTP ' . $eliminarBenefWeb['status'], 'Web → API');

// La Web vuelve a crear el beneficiario: debe ser visible por API.
$crearBenefWeb = web('POST', '/admin/beneficiarios', [
    'nombre_completo'  => $benefNombreA,
    'email'            => $userAEmail,
    'numero_documento' => 'QA' . substr($stamp, -8) . 'A',
    'activo'           => '1',
]);
$benefAId = (int) dbValor('SELECT id FROM beneficiarios_sena WHERE email = ?', [$userAEmail]);
$benefCreadoWebApi = api('GET', '/admin/beneficiarios', $adminToken);
$benefCreadoWebVisible = false;
foreach (($benefCreadoWebApi['body']['data'] ?? $benefCreadoWebApi['body'] ?? []) as $b) {
    if (($b['email'] ?? '') === $userAEmail) {
        $benefCreadoWebVisible = true;
        break;
    }
}
test('Web crea beneficiario y el API lo refleja', $crearBenefWeb['status'] === 302 && $benefAId > 0 && $benefCreadoWebVisible, 'HTTP ' . $crearBenefWeb['status'] . ' id=' . $benefAId, 'Web → API');

/* ===========================================================================
 * MÓDULO 6 — Códigos QR: generación Móvil, validación Web/API
 * ========================================================================= */
modulo('MÓDULO 6 — QR generado en Móvil, validado en Web y API');

$qrA = api('POST', '/canje/generar-qr', $tokenA);
$codigoQrA = $qrA['body']['codigo_qr'] ?? $qrA['body']['token'] ?? null;
test('Móvil/API genera código QR', $qrA['status'] === 200 && !empty($codigoQrA), 'HTTP ' . $qrA['status'] . ' codigo=' . ($codigoQrA ?? '?'), 'API / QR');

if ($codigoQrA) {
    $validarWeb = web('POST', '/canje/validar', ['codigo_qr' => $codigoQrA]);
    test('La Web valida el QR generado en el Móvil', $validarWeb['status'] === 200 && ($validarWeb['body']['valido'] ?? false) === true, 'HTTP ' . $validarWeb['status'], 'API → Web / QR');

    $canjeEstado = dbValor('SELECT estado FROM canjes WHERE codigo_qr = ?', [$codigoQrA]);
    test('El canje queda "entregado" en la base de datos', $canjeEstado === 'entregado', 'estado=' . ($canjeEstado ?? '?'), 'BD / QR');

    $qrTokenUsado = dbValor('SELECT usado FROM qr_tokens WHERE token = ?', [$codigoQrA]);
    test('El token QR móvil se marca como usado', (int) $qrTokenUsado === 1, 'usado=' . ($qrTokenUsado ?? '?'), 'BD / QR');

    $validarWebRepetido = web('POST', '/canje/validar', ['codigo_qr' => $codigoQrA]);
    test('Un QR ya usado no se puede validar dos veces (409)', $validarWebRepetido['status'] === 409, 'HTTP ' . $validarWebRepetido['status'], 'Seguridad / QR');

    $validarApiRepetido = api('POST', '/canje/validar', $adminToken, ['codigo_qr' => $codigoQrA]);
    test('El API también rechaza el QR ya usado (409)', $validarApiRepetido['status'] === 409, 'HTTP ' . $validarApiRepetido['status'], 'Seguridad / QR');

    $misCanjesA = api('GET', '/canjes/me', $tokenA);
    $canjeEnApi = false;
    foreach (($misCanjesA['body']['data'] ?? []) as $c) {
        if (($c['codigo_qr'] ?? '') === $codigoQrA && in_array($c['estado'] ?? '', ['entregado', 'exitoso'], true)) {
            $canjeEnApi = true;
        }
    }
    test('El historial Móvil refleja el canje validado en Web', $canjeEnApi, 'HTTP ' . $misCanjesA['status'], 'Web → API / QR');
}

// Segundo usuario: QR generado en Móvil y validado en API
$crearBenefB = api('POST', '/admin/beneficiarios', $adminToken, [
    'nombre_completo'  => "QA Beneficiario B {$stamp}",
    'email'            => $userBEmail,
    'numero_documento' => 'QA' . substr($stamp, -8) . 'B',
    'activo'           => true,
]);
$benefBId = $crearBenefB['body']['data']['id'] ?? null;

$qrB = api('POST', '/canje/generar-qr', $tokenB);
$codigoQrB = $qrB['body']['codigo_qr'] ?? $qrB['body']['token'] ?? null;
test('Segundo usuario genera su QR', $qrB['status'] === 200 && !empty($codigoQrB), 'HTTP ' . $qrB['status'], 'API / QR');

if ($codigoQrB) {
    $validarApi = api('POST', '/canje/validar', $adminToken, ['codigo_qr' => $codigoQrB]);
    test('El API valida el QR generado en el Móvil', $validarApi['status'] === 200 && ($validarApi['body']['success'] ?? false) === true, 'HTTP ' . $validarApi['status'], 'API / QR');

    $validarWebRepetidoB = web('POST', '/canje/validar', ['codigo_qr' => $codigoQrB]);
    test('La Web rechaza el QR ya validado por API (409)', $validarWebRepetidoB['status'] === 409, 'HTTP ' . $validarWebRepetidoB['status'], 'Seguridad / QR');
}

// QR expirado
$expiredCode = 'FP-QR-QA-EXPIRED-' . $stamp;
$stmt = db()->prepare("INSERT INTO canjes (usuario_id, restaurante_id, monto, fecha_canje, periodo, estado, detalle, codigo_qr, expira_en)
    VALUES (?, 1, 0, ?, ?, 'pendiente', 'Prueba de QR expirado', ?, ?)");
$stmt->execute([
    $userIdA,
    date('Y-m-d', strtotime('-1 day')),
    'qa-expired-' . $stamp,
    $expiredCode,
    date('Y-m-d H:i:s', strtotime('-1 day')),
]);

$qrExpiradoApi = api('POST', '/canje/validar', $adminToken, ['codigo_qr' => $expiredCode]);
test('API rechaza QR expirado con 410', $qrExpiradoApi['status'] === 410, 'HTTP ' . $qrExpiradoApi['status'], 'Seguridad / QR');

$qrExpiradoWeb = web('POST', '/canje/validar', ['codigo_qr' => $expiredCode]);
test('Web rechaza QR expirado con 410', $qrExpiradoWeb['status'] === 410, 'HTTP ' . $qrExpiradoWeb['status'], 'Seguridad / QR');

$qrInexistenteApi = api('POST', '/canje/validar', $adminToken, ['codigo_qr' => 'FP-QR-NO-EXISTE-' . $stamp]);
test('API rechaza QR inexistente con 404', $qrInexistenteApi['status'] === 404, 'HTTP ' . $qrInexistenteApi['status'], 'Seguridad / QR');

/* ===========================================================================
 * MÓDULO 7 — Seguridad de autenticación
 * ========================================================================= */
modulo('MÓDULO 7 — Seguridad de tokens y autenticación');

$loginDemo = api('POST', '/auth/login', null, ['email' => 'carlos.aprendiz@soy.sena.edu.co', 'password' => 'password123']);
$demoToken = $loginDemo['body']['token'] ?? null;
test('Login demo sigue funcionando con contraseña válida', $loginDemo['status'] === 200 && !empty($demoToken), 'HTTP ' . $loginDemo['status'], 'API / Autenticación');

if ($demoToken) {
    [$h, $p, $s] = array_pad(explode('.', $demoToken), 3, '');
    $payload = json_decode(b64urlDecode($p), true) ?: [];
    $payload['id'] = (int) dbValor('SELECT id FROM usuarios WHERE email = ?', ['admin@foodpass.com']);
    $payload['email'] = 'admin@foodpass.com';
    $payload['role'] = 'admin';
    $forged = $h . '.' . b64urlEncode(json_encode($payload)) . '.' . $s;
    $meForge = api('GET', '/users/me', $forged);
    test('Token JWT manipulado es rechazado con 401', $meForge['status'] === 401, 'HTTP ' . $meForge['status'], 'Seguridad');
}

$sinToken = api('GET', '/users/me');
test('Perfil sin token es rechazado con 401', $sinToken['status'] === 401, 'HTTP ' . $sinToken['status'], 'Seguridad');

$tokenBasura = api('GET', '/users/me', 'esto-no-es-un-token');
test('Token basura es rechazado con 401', $tokenBasura['status'] === 401, 'HTTP ' . $tokenBasura['status'], 'Seguridad');

/* ===========================================================================
 * RESUMEN
 * ========================================================================= */
$duracion = round(microtime(true) - $inicio, 2);

echo PHP_EOL;
linea('*');
echo '  RESUMEN DE PRUEBAS BIDIRECCIONALES' . PHP_EOL;
linea('*');
echo '  Total:    ' . ($totalPass + $totalFail + $totalSkip) . PHP_EOL;
echo '  Pasadas:  ' . $totalPass . PHP_EOL;
echo '  Fallidas: ' . $totalFail . PHP_EOL;
echo '  Omitidas: ' . $totalSkip . PHP_EOL;
echo '  Duración: ' . $duracion . ' s' . PHP_EOL;
linea('*');

$directorio = __DIR__ . DIRECTORY_SEPARATOR . 'resultados';
if (!is_dir($directorio)) {
    mkdir($directorio, 0777, true);
}

$archivo = $directorio . DIRECTORY_SEPARATOR . "resultados_bidireccional_{$stamp}.json";
file_put_contents($archivo, json_encode([
    'fecha'       => date('Y-m-d H:i:s'),
    'servidor'    => BASE_URL,
    'base_datos'  => DB_NAME,
    'duracion'    => $duracion,
    'total'       => $totalPass + $totalFail + $totalSkip,
    'pasadas'     => $totalPass,
    'fallidas'    => $totalFail,
    'omitidas'    => $totalSkip,
    'resultado'   => $totalFail === 0 ? 'TODO OK' : 'HAY FALLOS',
    'pruebas'     => $resultados,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo '  Resultados guardados en: ' . $archivo . PHP_EOL . PHP_EOL;

limpiar();

exit($totalFail === 0 ? 0 : 1);
