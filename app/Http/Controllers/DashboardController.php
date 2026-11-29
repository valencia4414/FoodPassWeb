<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Canje;

class DashboardController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();

        // Restringir al rol admin exclusivamente a la gestión de platillos del día
        if ($usuario && $usuario->isAdmin()) {
            return redirect()->route('admin.platillos.index');
        }

        $totalCanjes = Canje::where('usuario_id', $usuario->id)->count();
        $canjesRecientes = Canje::with('restaurante')
            ->where('usuario_id', $usuario->id)
            ->latest('creado_en')
            ->take(5)
            ->get();

        return view('dashboard_foodpass.dashboard', compact('usuario', 'totalCanjes', 'canjesRecientes'));
    }
}
