<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\BeneficiarioSena;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('login_foodpass.register');
    }

    public function register(Request $request)
    {
        // Normalizar cédula y ficha (remover espacios, puntos, guiones)
        $rawCedula = $request->input('cedula') ?? $request->input('documento') ?? '';
        $cedulaNormalizada = preg_replace('/[^0-9]/', '', (string) $rawCedula);
        $fichaNormalizada  = preg_replace('/[^0-9]/', '', (string) $request->input('ficha'));

        $request->merge([
            'cedula' => $cedulaNormalizada,
            'ficha'  => $fichaNormalizada,
            'email'  => strtolower(trim((string) $request->email)),
        ]);

        $request->validate([
            'cedula'   => 'required|numeric|digits_between:5,20',
            'ficha'    => 'required|numeric|digits_between:4,10',
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255',
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers(),
            ],
        ], [
            'cedula.required'       => 'El número de cédula es obligatorio.',
            'cedula.numeric'        => 'La cédula debe contener únicamente números.',
            'cedula.digits_between' => 'La cédula debe tener entre 5 y 20 dígitos.',
            'ficha.required'        => 'La ficha del curso es obligatoria.',
            'ficha.numeric'         => 'La ficha debe contener únicamente números.',
            'ficha.digits_between'  => 'La ficha debe tener entre 4 y 10 dígitos.',
            'name.required'         => 'El nombre completo es obligatorio.',
            'email.required'        => 'El correo electrónico es obligatorio.',
            'email.email'           => 'Ingresa un correo electrónico válido.',
            'password.required'     => 'La contraseña es obligatoria.',
            'password.confirmed'    => 'Las contraseñas no coinciden.',
            'password.min'          => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        // Verificar que la cédula esté en el padrón oficial activo
        $beneficiarioPadron = BeneficiarioSena::where('numero_documento', $cedulaNormalizada)
            ->where('activo', true)
            ->first();

        if (!$beneficiarioPadron) {
            $mensajeError = 'Tu cédula no está registrada como beneficiario activo del SENA.';

            if ($request->expectsJson() || $request->is('api/*') || $request->is('auth/*')) {
                return response()->json([
                    'success' => false,
                    'message' => $mensajeError,
                    'error'   => 'no_beneficiario',
                ], 403);
            }

            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('rechazo_beneficiario', true)
                ->withErrors(['cedula' => $mensajeError]);
        }

        // Verificar duplicados por cédula o email
        $usuarioExistente = User::where('documento', $cedulaNormalizada)
            ->orWhere('email', $request->email)
            ->first();

        if ($usuarioExistente) {
            $mensajeDuplicado = $usuarioExistente->documento === $cedulaNormalizada
                ? 'Ya existe una cuenta registrada con este número de cédula. Por favor inicia sesión.'
                : 'Ya existe una cuenta registrada con este correo electrónico. Por favor inicia sesión.';

            if ($request->expectsJson() || $request->is('api/*') || $request->is('auth/*')) {
                return response()->json([
                    'success' => false,
                    'message' => $mensajeDuplicado,
                    'error'   => 'usuario_duplicado',
                ], 409);
            }

            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors(['cedula' => $mensajeDuplicado]);
        }

        $nombreUsuario = trim($request->name) ?: $beneficiarioPadron->nombre_completo;

        // Crear usuario con ficha
        $user = User::create([
            'nombre'        => $nombreUsuario,
            'name'          => $nombreUsuario,
            'email'         => $request->email,
            'documento'     => $cedulaNormalizada,
            'ficha'         => $fichaNormalizada,
            'password_hash' => Hash::make($request->password),
            'password'      => $request->password,
            'activo'        => true,
        ]);

        // Asignar rol beneficiario
        $rolBeneficiario = Role::firstOrCreate(
            ['nombre' => 'beneficiario'],
            ['descripcion' => 'Aprendiz Beneficiario SENA']
        );
        $user->roles()->sync([$rolBeneficiario->id]);

        Auth::login($user);
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        if ($request->expectsJson() || $request->is('api/*') || $request->is('auth/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Cuenta creada exitosamente.',
                'user'    => [
                    'id'        => $user->id,
                    'nombre'    => $user->nombre,
                    'email'     => $user->email,
                    'documento' => $user->documento,
                    'ficha'     => $user->ficha,
                    'rol'       => 'beneficiario',
                ],
            ], 201);
        }

        return redirect()->route('dashboard')
            ->with('success', '¡Cuenta creada con éxito! Tu beneficio alimentario SENA está activo.');
    }
}
