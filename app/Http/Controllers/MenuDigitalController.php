<?php

namespace App\Http\Controllers;

use App\Models\Platillo;
use App\Models\Restaurante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuDigitalController extends Controller
{
    public function index(Request $request)
    {
        $usuario = Auth::user();

        // Restaurante principal (Cafetería SENA)
        $restaurante = Restaurante::first();

        $momentosPermitidos = ['desayuno', 'almuerzo', 'refrigerio'];
        $momentoActivo = $request->query('momento', 'almuerzo');
        if (! in_array($momentoActivo, $momentosPermitidos, true)) {
            $momentoActivo = 'almuerzo';
        }

        // Cargar todos los platillos para permitir cambiar de horario sin recargar.
        $platillos = Platillo::with('categoriaRelacion')
            ->when($restaurante, fn ($q) => $q->where('restaurante_id', $restaurante->id))
            ->orderBy('nombre')
            ->get();

        $conteoPlatillos = $platillos->countBy('momento')->all();

        $platillosParaHero = $platillos->map(fn ($item) => [
            'id' => $item->id,
            'nombre' => $item->nombre,
            'descripcion' => $item->descripcion,
            'precio' => $item->precio,
            'momento' => $item->momento,
            'disponible' => $item->disponible,
        ])->values();

        return view('men_digital_foodpass.menu_digital', compact(
            'usuario',
            'restaurante',
            'platillos',
            'platillosParaHero',
            'momentoActivo',
            'conteoPlatillos'
        ));
    }
}
