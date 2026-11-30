<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\BeneficiarioSena;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showRegister()
    {
        if (Auth::check()) return redirect()->route('dashboard');
        return view('login_foodpass.register');
    }

    public function register(Request $request)
    {
        $rawCedula = $request->input('cedula') ?? $request->input('documento') ?? '';
        $cedulaNormalizada = preg_replace('/[^0-9]/', '', (string) $rawCedula);
        $fichaNormalizada  = preg_replace('/[^0-9]/', '', (string) $request->input('ficha'));

        $request->merge([
            'cedula' => $cedulaNormalizada, 'ficha'  => $fichaNormalizada, 'email'  => strtolower(trim((string) $request->email)),
        ]);

        $request->validate([
            'cedula'   => 'required|numeric|digits_between:5,20',
            'ficha'    => 'required|numeric|digits_between:4,10',
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->mixedCase()->numbers()],
        ], [
            'cedula.required' => 'El número de cédula es obligatorio.', 'cedula.numeric' => 'La cédula debe ser numérica.',
            'cedula.digits_between' => 'La cédula debe tener entre 5 y 20 dígitos.',
            'ficha.required' => 'La ficha es obligatoria.', 'ficha.numeric' => 'La ficha debe ser numérica.',
            'ficha.digits_between' => 'La ficha debe tener entre 4 y 10 dígitos.',
            'name.required' => 'El nombre es obligatorio.', 'email.required' => 'El correo es obligatorio.', 'email.email' => 'Correo inválido.',
            'password.required' => 'La contraseña es obligatoria.', 'password.confirmed' => 'Las contraseñas no coinciden.', 'password.min' => 'Mínimo 8 caracteres.',
        ]);

        $beneficiarioPadron = BeneficiarioSena::where('numero_documento', $cedulaNormalizada)->where('activo', true)->first();

        if (!$beneficiarioPadron) {
            $mensajeError = 'Tu cédula no está registrada como beneficiario activo del SENA.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $mensajeError, 'error' => 'no_beneficiario'], 403);
            }
            return back()->withInput($request->except(['password', 'password_confirmation']))->with('rechazo_beneficiario', true)->withErrors(['cedula' => $mensajeError]);
        }

        // Verificar que el email no esté ya registrado
        if (User::where('email', $request->email)->exists()) {
            $msg = 'Este correo ya está registrado. Intenta iniciar sesión.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 409);
            }
            return back()->withInput($request->except(['password', 'password_confirmation']))->withErrors(['email' => $msg]);
        }

        $user = User::create([
            'nombre'        => trim($request->name),
            'email'         => $request->email,
            'password_hash' => Hash::make($request->password),
            'documento'     => $cedulaNormalizada,
            'ficha'         => $fichaNormalizada,
            'activo'        => true,
        ]);

        $user->assignRole('beneficiario');

        Auth::login($user);
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Cuenta creada exitosamente.', 'user' => ['id' => $user->id, 'nombre' => $user->nombre, 'email' => $user->email, 'documento' => $user->documento, 'ficha' => $user->ficha, 'rol' => 'beneficiario']], 201);
        }

        return redirect()->route('dashboard')->with('success', '¡Cuenta creada con éxito!');
    }
}
