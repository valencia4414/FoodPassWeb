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

        // Restringir al rol admin exclusivamente a la gestión de platillos
        if ($usuario && $usuario->isAdmin()) {
            return redirect()->route('admin.platillos.index');
        }

        $totalCanjes = $usuario->canjes()->count();
        $canjesRecientes = $usuario->canjes()
            ->with('restaurante')
            ->orderByDesc('creado_en')
            ->limit(5)
            ->get()
            ->map(function ($canje) {
                $canje->detalle = $canje->detalle ?: 'Canje de beneficio alimentario';
                if (!$canje->restaurante) {
                    $canje->setRelation('restaurante', \App\Models\Restaurante::make([
                        'nombre' => 'Cafetería SENA',
                    ]));
                }
                return $canje;
            });

        return view('dashboard_foodpass.dashboard', compact('usuario', 'totalCanjes', 'canjesRecientes'));
    }
}
