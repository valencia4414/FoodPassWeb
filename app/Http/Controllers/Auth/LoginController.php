<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use App\Models\LoginHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('login_foodpass.login');
    }

    public function login(Request $request, OtpService $otpService)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'Ingresa un correo válido.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'Mínimo 6 caracteres.',
        ]);

        $remember = $request->boolean('remember');

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password_hash)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Correo o contraseña incorrectos.']);
        }

        if (!$user->activo) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Tu cuenta está inactiva. Contacta a Bienestar al Aprendiz.']);
        }

        if ($user->isAdmin() && env('ENABLE_ADMIN_OTP', false)) {
            try {
                $otpService->generateAndSend($user);
                $request->session()->put('otp_user_id', $user->id);
                $request->session()->put('otp_remember', $remember);

                return redirect()->route('otp.verify')
                    ->with('status', 'Enviamos un código de verificación a tu correo.');
            } catch (\Throwable $e) {}
        }

        Auth::login($user, $remember);
        $request->session()->regenerate();

        // GUARDAR HISTORIAL
        try {
            LoginHistory::create([
                'user_id'    => $user->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'login_at'   => now(),
            ]);
        } catch (\Exception $e) {
            // Si falla, no detenemos el login
        }

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->forget(['foodpass_api_token', 'pending_foodpass_api_token']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
