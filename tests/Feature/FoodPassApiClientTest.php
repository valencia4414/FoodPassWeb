<?php

namespace Tests\Feature;

use App\Services\FoodPassApiClient;
use App\Services\FoodPassApiException;
use App\Models\User;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FoodPassApiClientTest extends TestCase
{
    public function test_authenticated_requests_send_the_session_jwt_and_unwrap_data(): void
    {
        config(['services.foodpass_api.url' => 'http://127.0.0.1:3000/api']);
        session()->put('foodpass_api_token', 'test-jwt');
        Http::fake([
            '127.0.0.1:3000/api/users/me' => Http::response([
                'success' => true,
                'message' => 'Perfil obtenido',
                'data' => ['id' => 7, 'name' => 'Ana'],
            ]),
        ]);

        $profile = app(FoodPassApiClient::class)->getProfile();

        $this->assertSame(['id' => 7, 'name' => 'Ana'], $profile);
        Http::assertSent(fn (Request $request) => $request->hasHeader('Authorization', 'Bearer test-jwt'));
    }

    public function test_api_errors_are_reported_with_the_api_message_and_status(): void
    {
        config(['services.foodpass_api.url' => 'http://127.0.0.1:3000/api']);
        Http::fake([
            '127.0.0.1:3000/api/auth/login' => Http::response([
                'success' => false,
                'message' => 'Credenciales incorrectas.',
            ], 401),
        ]);

        try {
            app(FoodPassApiClient::class)->login('ana@example.test', 'wrong-password');
            $this->fail('Se esperaba que la API rechazara las credenciales.');
        } catch (FoodPassApiException $exception) {
            $this->assertSame(401, $exception->getCode());
            $this->assertSame('Credenciales incorrectas.', $exception->getMessage());
        }
    }

    public function test_existing_laravel_sessions_exchange_for_an_api_jwt(): void
    {
        config([
            'services.foodpass_api.url' => 'http://127.0.0.1:3000/api',
            'services.foodpass_api.internal_key' => 'test-internal-key',
        ]);
        $user = new User();
        $user->setAttribute('id', 42);
        Auth::login($user);
        Http::fake([
            '127.0.0.1:3000/api/auth/web-session' => Http::response([
                'success' => true,
                'data' => ['token' => 'exchanged-jwt'],
            ]),
            '127.0.0.1:3000/api/users/me' => Http::response([
                'success' => true,
                'data' => ['id' => 42, 'name' => 'Ana'],
            ]),
        ]);

        $profile = app(FoodPassApiClient::class)->getProfile();

        $this->assertSame(42, $profile['id']);
        Http::assertSent(fn (Request $request) => $request->url() === 'http://127.0.0.1:3000/api/auth/web-session'
            && $request->hasHeader('X-FoodPass-Internal-Key', 'test-internal-key'));
        Http::assertSent(fn (Request $request) => $request->url() === 'http://127.0.0.1:3000/api/users/me'
            && $request->hasHeader('Authorization', 'Bearer exchanged-jwt'));
    }
}
