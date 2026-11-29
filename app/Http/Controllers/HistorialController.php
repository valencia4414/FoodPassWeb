<?php

namespace App\Http\Controllers;

use App\Models\Canje;
use Illuminate\Http\Request;

class HistorialController extends Controller
{
    public function index(Request $request)
    {
        $query = Canje::with('restaurante')
            ->where('usuario_id', auth()->id());

        if ($request->filter === 'ultimos_30') {
            $query->where('creado_en', '>=', now()->subDays(30));
        } elseif ($request->filter === 'pendientes') {
            $query->where('estado', 'pendiente');
        }

        $canjes = $query->orderByDesc('creado_en')->paginate(10);

        return view('historial_foodpass.index', compact('canjes'));
    }

    // API JSON (por si la consume app móvil)
    public function canjes(Request $request)
    {
        $canjes = Canje::with('restaurante:id,nombre')
            ->where('usuario_id', auth()->id())
            ->orderBy('id', 'desc')
            ->paginate(10);

        return response()->json($canjes);
    }
}
