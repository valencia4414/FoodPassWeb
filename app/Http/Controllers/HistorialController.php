<?php

namespace App\Http\Controllers;

use App\Models\Canje;
use App\Models\Restaurante;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class HistorialController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Canje::where('usuario_id', $user->id)
            ->with('restaurante');

        if ($request->filter === 'ultimos_30') {
            $query->where('fecha_canje', '>=', now()->subDays(30));
        } elseif ($request->filter === 'pendientes') {
            $query->where('estado', 'pendiente');
        }

        $canjes = $query->orderByDesc('creado_en')->paginate(10);

        // Asegurar que cada canje tenga un restaurante
        $canjes->getCollection()->transform(function ($canje) {
            if (!$canje->restaurante) {
                $canje->setRelation('restaurante', Restaurante::make([
                    'nombre' => 'Cafetería SENA',
                ]));
            }
            return $canje;
        });

        return view('historial_foodpass.index', compact('canjes'));
    }

    public function canjes(Request $request)
    {
        $user = auth()->user();
        $canjes = Canje::where('usuario_id', $user->id)
            ->with('restaurante')
            ->orderByDesc('creado_en')
            ->get();

        return response()->json($canjes);
    }
}
