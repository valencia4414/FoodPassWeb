<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use App\Models\LoginHistory;

class PerfilController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();
        return view('mi_perfil_foodpass.perfil', compact('usuario'));
    }

    public function seguridad()
    {
        $usuario = Auth::user();
        return view('mi_perfil_foodpass.seguridad', compact('usuario'));
    }

    public function ayuda()
    {
        return view('mi_perfil_foodpass.ayuda');
    }

    public function soporte()
    {
        return view('mi_perfil_foodpass.soporte');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        if ($request->filled('ficha')) {
            $request->merge([
                'ficha' => preg_replace('/[^0-9]/', '', (string) $request->input('ficha')),
            ]);
        }

        $rules = [
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:usuarios,email,' . $user->id,
            'ficha' => 'nullable|numeric|digits_between:4,10',
            'foto_perfil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        $request->validate($rules, [
            'name.required'        => 'El nombre es obligatorio.',
            'email.required'       => 'El correo es obligatorio.',
            'email.email'          => 'Ingresa un correo válido.',
            'email.unique'         => 'Este correo ya está registrado por otro usuario.',
            'ficha.numeric'        => 'La ficha debe contener solo números.',
            'ficha.digits_between' => 'La ficha debe tener entre 4 y 10 dígitos.',
            'foto_perfil.image'    => 'El archivo debe ser una imagen.',
            'foto_perfil.max'      => 'La imagen no debe pesar más de 2MB.',
        ]);

        $data = [
            'nombre' => $request->name,
            'email'  => $request->email,
            'ficha'  => $request->filled('ficha') ? $request->ficha : null,
        ];

        if ($request->hasFile('foto_perfil')) {
            if ($user->foto_perfil && Storage::disk('public')->exists($user->foto_perfil)) {
                Storage::disk('public')->delete($user->foto_perfil);
            }
            $data['foto_perfil'] = $request->file('foto_perfil')->store('avatars', 'public');
        }

        $user->update($data);

        return back()->with('success', 'Perfil actualizado correctamente.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => [
                'required',
                Password::min(8)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ], [
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.letters' => 'La contraseña debe contener al menos una letra.',
            'password.mixed' => 'La contraseña debe contener al menos una mayúscula y una minúscula.',
            'password.numbers' => 'La contraseña debe contener al menos un número.',
            'password.symbols' => 'La contraseña debe contener al menos un símbolo (ej. @, #, $).',
        ]);

        $user = Auth::user();
        $user->password_hash = Hash::make($request->password);
        $user->save();

        return back()->with('success_password', '¡Tu contraseña ha sido actualizada con éxito!');
    }

    public function sesiones()
    {
        $usuario = Auth::user();
        
        $sesiones = DB::table('sessions')
            ->where('user_id', $usuario->id)
            ->orderBy('last_activity', 'desc')
            ->get();

        if ($sesiones->isEmpty()) {
            $sesiones = collect([
                (object) [
                    'id' => session()->getId(),
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent() ?? '',
                    'last_activity' => now()->timestamp,
                ],
            ]);
        }
        
        return view('mi_perfil_foodpass.sesiones', compact('usuario', 'sesiones'));
    }

    public function historialInicios()
    {
        $usuario = Auth::user();
        
        $historial = LoginHistory::where('user_id', $usuario->id)
            ->orderBy('login_at', 'desc')
            ->paginate(10);
            
        return view('mi_perfil_foodpass.historial', compact('usuario', 'historial'));
    }
}