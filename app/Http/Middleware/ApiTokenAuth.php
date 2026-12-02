<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ApiTokenAuth
{
    /**
     * Clave secreta usada para firmar los tokens de la API.
     * Puede sobreescribirse con API_JWT_SECRET en el archivo .env.
     */
    const JWT_SECRET = 'foodpass_super_secret_key_2024';

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado. Token no proporcionado.',
            ], 401);
        }

        $user = $this->resolveUserFromToken($token);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Token inválido o expirado.',
            ], 401);
        }

        Auth::setUser($user);
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }

    /**
     * Resuelve el usuario a partir del token Bearer.
     *
     * Reglas de seguridad:
     *  - Un JWT solo es válido si su firma HMAC es correcta y no está expirado.
     *  - Los tokens de sesión se guardan hasheados (SHA-256) en sesiones_activas.
     *  - No se aceptan IDs numéricos ni tokens sin verificar.
     */
    protected function resolveUserFromToken(string $token): ?User
    {
        $parts = explode('.', $token);

        if (count($parts) === 3) {
            return $this->resolveJwt($token, $parts);
        }

        // Token opaco de sesión (compatibilidad con clientes antiguos).
        $hash = hash('sha256', $token);
        $sesion = DB::table('sesiones_activas')
            ->where('token_id', $hash)
            ->where('activo', 1)
            ->first();

        if (!$sesion && strlen($token) <= 64) {
            // Compatibilidad con registros antiguos que guardaban el token en claro.
            $sesion = DB::table('sesiones_activas')
                ->where('token_id', $token)
                ->where('activo', 1)
                ->first();
        }

        return $sesion ? User::find($sesion->usuario_id) : null;
    }

    /**
     * Valida la firma, la expiración y el usuario de un JWT.
     */
    protected function resolveJwt(string $token, array $parts): ?User
    {
        [$b64Header, $b64Payload, $b64Sig] = $parts;

        $payloadJson = $this->base64UrlDecode($b64Payload);
        $payload = json_decode((string) $payloadJson, true);

        if (!is_array($payload) || empty($payload['id'])) {
            return null;
        }

        $providedSignature = $this->base64UrlDecode($b64Sig);
        $expectedSignature = hash_hmac(
            'sha256',
            "{$b64Header}.{$b64Payload}",
            $this->secret(),
            true
        );

        if ($providedSignature === null || !hash_equals($expectedSignature, $providedSignature)) {
            return null;
        }

        if (isset($payload['exp']) && time() >= (int) $payload['exp']) {
            return null;
        }

        // Si la sesión existe y fue cerrada, el token deja de ser válido.
        try {
            $sesion = DB::table('sesiones_activas')
                ->where('token_id', hash('sha256', $token))
                ->first();

            if ($sesion && !(bool) $sesion->activo) {
                return null;
            }
        } catch (\Throwable $e) {
            // Si la tabla no existe se mantiene la validación criptográfica del JWT.
        }

        $user = User::find((int) $payload['id']);

        return ($user && $user->activo) ? $user : null;
    }

    /**
     * Genera un token firmado para un usuario.
     */
    public static function createTokenForUser(
        User $user,
        int $expiresInHours = 24,
        string $plataforma = 'mobile'
    ): string {
        $header = self::base64UrlEncode(json_encode([
            'typ' => 'JWT',
            'alg' => 'HS256',
        ]));

        $payload = self::base64UrlEncode(json_encode([
            'id'     => $user->id,
            'email'  => $user->email,
            'role'   => $user->role,
            'nombre' => $user->nombre,
            'iat'    => time(),
            'exp'    => time() + ($expiresInHours * 3600),
            'jti'    => bin2hex(random_bytes(8)),
        ]));

        $signature = self::base64UrlEncode(hash_hmac(
            'sha256',
            "{$header}.{$payload}",
            self::secretStatic(),
            true
        ));

        $jwt = "{$header}.{$payload}.{$signature}";

        try {
            DB::table('sesiones_activas')->updateOrInsert(
                ['token_id' => hash('sha256', $jwt)],
                [
                    'usuario_id' => $user->id,
                    'plataforma' => $plataforma,
                    'activo'     => 1,
                    'created_at' => now(),
                ]
            );
        } catch (\Throwable $e) {
            // La API sigue funcionando con la firma JWT aunque la tabla no exista.
        }

        return $jwt;
    }

    protected function secret(): string
    {
        return self::secretStatic();
    }

    protected static function secretStatic(): string
    {
        $configured = env('API_JWT_SECRET');

        return is_string($configured) && $configured !== ''
            ? $configured
            : self::JWT_SECRET;
    }

    protected static function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    protected function base64UrlDecode(string $value): ?string
    {
        $remainder = strlen($value) % 4;
        if ($remainder) {
            $value .= str_repeat('=', 4 - $remainder);
        }

        $decoded = base64_decode(strtr($value, '-_', '+/'), true);

        return $decoded === false ? null : $decoded;
    }
}
