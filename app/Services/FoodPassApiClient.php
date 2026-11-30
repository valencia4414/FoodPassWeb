<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class FoodPassApiClient
{
    public function login(string $email, string $password): array
    {
        return $this->request('POST', 'auth/login', [
            'email' => $email,
            'password' => $password,
        ], false);
    }

    public function register(array $data): array
    {
        return $this->request('POST', 'auth/register', $data, false);
    }

    public function createWebSession(int $userId): array
    {
        $internalKey = (string) config('services.foodpass_api.internal_key');
        if ($internalKey === '') {
            throw new FoodPassApiException('Configura FOODPASS_API_INTERNAL_KEY en Laravel y en la API.', 500);
        }

        return $this->request(
            'POST',
            'auth/web-session',
            ['user_id' => $userId],
            false,
            ['X-FoodPass-Internal-Key' => $internalKey]
        );
    }

    public function getMenu(): array
    {
        return $this->request('GET', 'platillos', [], false);
    }

    public function getProfile(): array
    {
        return $this->request('GET', 'users/me');
    }

    public function updateProfile(array $data): array
    {
        return $this->request('PUT', 'users/me', $data);
    }

    public function updatePassword(string $password): array
    {
        return $this->request('PUT', 'users/me/password', ['password' => $password]);
    }

    public function generateRedemptionCode(?string $type = null): array
    {
        return $this->request('POST', 'canje/generar-qr', array_filter([
            'tipo_canje' => $type,
        ]));
    }

    public function getActiveRedemptionCode(): array
    {
        return $this->request('GET', 'canje/actual');
    }

    public function verifyRedemption(string $value): array
    {
        $key = str_starts_with(strtoupper($value), 'FP-') ? 'code' : 'token';

        return $this->request('POST', 'canje/canjear', [$key => $value]);
    }

    public function getMyRedemptions(): array
    {
        return $this->request('GET', 'canjes/me');
    }

    public function getNotifications(): array
    {
        return $this->request('GET', 'notificaciones');
    }

    public function markNotificationsAsRead(): array
    {
        return $this->request('PATCH', 'notificaciones/leer');
    }

    public function getUsers(): array
    {
        return $this->request('GET', 'users');
    }

    public function updateUser(int $id, array $data): array
    {
        return $this->request('PUT', "users/{$id}", $data);
    }

    public function deleteUser(int $id): array
    {
        return $this->request('DELETE', "users/{$id}");
    }

    public function getDashboardSummary(): array
    {
        return $this->request('GET', 'dashboard/summary');
    }

    private function request(
        string $method,
        string $path,
        array $data = [],
        bool $authenticated = true,
        array $headers = []
    ): array
    {
        $baseUrl = rtrim((string) config('services.foodpass_api.url'), '/');
        if ($baseUrl === '') {
            throw new FoodPassApiException('La URL de la API FoodPass no está configurada.', 500);
        }

        $request = Http::baseUrl($baseUrl)
            ->acceptJson()
            ->timeout((int) config('services.foodpass_api.timeout', 5));

        if ($authenticated) {
            $token = session('foodpass_api_token');
            if (!is_string($token) || $token === '') {
                $userId = Auth::id();
                if (!$userId) {
                    $this->expireSession('Tu sesión con FoodPass API expiró. Inicia sesión nuevamente.');
                }

                $sessionData = $this->createWebSession((int) $userId);
                $token = $sessionData['token'] ?? null;
                if (!is_string($token) || $token === '') {
                    throw new FoodPassApiException('La API no devolvió una sesión válida.', 502);
                }
                session()->put('foodpass_api_token', $token);
            }
            $request = $request->withToken($token);
        }

        if ($headers !== []) {
            $request = $request->withHeaders($headers);
        }

        try {
            $response = $request->send($method, ltrim($path, '/'), $data === [] ? [] : ['json' => $data]);
        } catch (ConnectionException $exception) {
            throw new FoodPassApiException('No se pudo conectar con la API FoodPass. Verifica que el servidor esté activo.', 503, $exception);
        }

        $payload = $response->json();
        if ($authenticated && $response->status() === 401) {
            $message = is_array($payload) && is_string($payload['message'] ?? null)
                ? $payload['message']
                : 'Tu sesión con FoodPass API expiró. Inicia sesión nuevamente.';
            $this->expireSession($message);
        }

        if (!$response->successful() || !is_array($payload) || ($payload['success'] ?? false) !== true) {
            $message = is_array($payload) && is_string($payload['message'] ?? null)
                ? $payload['message']
                : 'La API FoodPass devolvió una respuesta inválida.';

            throw new FoodPassApiException($message, $response->status() ?: 502);
        }

        $result = $payload['data'] ?? [];
        if (!is_array($result)) {
            throw new FoodPassApiException('La API FoodPass devolvió datos con un formato inválido.', 502);
        }

        return $result;
    }

    private function expireSession(string $message): never
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        throw new HttpResponseException(
            redirect()->route('login')->withErrors(['email' => $message])
        );
    }
}
