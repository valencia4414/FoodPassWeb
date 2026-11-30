<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    public function redirect(Request $request)
    {
        $clientId = config('services.google.client_id');
        $redirectUri = config('services.google.redirect', url('/auth/google/callback'));

        if (!empty($clientId)) {
            $state = Str::random(40);
            $request->session()->put('google_oauth_state', $state);
            $params = http_build_query([
                'client_id' => $clientId, 'redirect_uri' => $redirectUri, 'response_type' => 'code',
                'scope' => 'openid email profile', 'access_type' => 'offline', 'include_granted_scopes' => 'true',
                'prompt' => 'select_account', 'state' => $state,
            ]);
            return redirect("https://accounts.google.com/o/oauth2/v2/auth?" . $params);
        }
        return redirect()->route('login', ['google_modal' => 1]);
    }

    public function callback(Request $request)
    {
        if ($request->has('error')) return redirect()->route('login')->with('error', 'Se canceló el inicio de sesión con Google.');
        $code = $request->input('code');
        if (!$code) return redirect()->route('login')->with('error', 'No se recibió el código.');

        try {
            $tokenResponse = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'code' => $code, 'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => config('services.google.redirect', url('/auth/google/callback')),
                'grant_type' => 'authorization_code',
            ]);
            if ($tokenResponse->failed()) return redirect()->route('login')->with('error', 'Error al autenticar.');

            $userResponse = Http::withToken($tokenResponse->json('access_token'))->get('https://www.googleapis.com/oauth2/v3/userinfo');
            if ($userResponse->failed()) return redirect()->route('login')->with('error', 'No se obtuvieron datos.');

            $googleData = $userResponse->json();
            $email = strtolower(trim($googleData['email'] ?? ''));
            $name = trim($googleData['name'] ?? 'Usuario Google');

            if (empty($email)) return redirect()->route('login')->with('error', 'La cuenta no tiene correo válido.');
            return $this->iniciarOSincronizarUsuario($email, $name, $request);

        } catch (\Throwable $e) {
            return redirect()->route('login')->with('error', 'Error inesperado.');
        }
    }

    public function vincularDirecto(Request $request)
    {
        if (!app()->environment('local', 'testing')) {
            return redirect()->route('login')
                ->with('error', 'El acceso de prueba con Google solo está disponible en desarrollo local.');
        }

        $request->validate(['email' => 'required|email|max:150', 'nombre' => 'nullable|string|max:150']);
        $email = strtolower(trim($request->email));
        $name = trim($request->nombre ?: explode('@', $email)[0]);
        return $this->iniciarOSincronizarUsuario($email, $name, $request);
    }

    protected function iniciarOSincronizarUsuario(string $email, string $name, Request $request)
    {
        $user = User::where('email', $email)->first();

        if ($user) {
            if (!$user->activo) return redirect()->route('login')->with('error', 'Cuenta inactiva.');
            Auth::login($user);
            if ($request->hasSession()) $request->session()->regenerate();
            return redirect()->intended(route('dashboard'))->with('success', "¡Bienvenido, {$user->name}!");
        }

        return redirect()->route('register')->with('error', 'Debes crear tu cuenta primero con tu cédula y ficha. Una vez registrado, podrás usar Google.');
    }
}