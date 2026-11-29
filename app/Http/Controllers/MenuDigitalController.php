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
        $restaurante = Restaurante::first();

        $momentosPermitidos = ['desayuno', 'almuerzo', 'refrigerio'];
        $momentoActivo = $request->query('momento', 'almuerzo');

        if (! in_array($momentoActivo, $momentosPermitidos, true)) {
            $momentoActivo = 'almuerzo';
        }

        // Cargar todos los platillos y asegurar que tengan un "momento" válido
        $platillos = Platillo::with('categoriaRelacion')
            ->when($restaurante, fn($q) => $q->where('restaurante_id', $restaurante->id))
            ->orderBy('nombre')
            ->get()
            ->map(function ($platillo) {
                // Si el campo 'momento' está vacío, intentamos deducirlo de la categoría
                $momentoReal = strtolower(trim($platillo->momento ?? ''));

                if (empty($momentoReal)) {
                    $catNombre = strtolower(trim($platillo->categoriaRelacion->nombre ?? ''));
                    if (str_contains($catNombre, 'desay')) {
                        $momentoReal = 'desayuno';
                    } elseif (str_contains($catNombre, 'refrig')) {
                        $momentoReal = 'refrigerio';
                    } else {
                        $momentoReal = 'almuerzo'; // Por defecto
                    }
                }

                // Normalizar el texto por si viene con mayúsculas o espacios extra
                if (str_contains($momentoReal, 'refrig')) $momentoReal = 'refrigerio';
                if (str_contains($momentoReal, 'desay')) $momentoReal = 'desayuno';
                if (str_contains($momentoReal, 'almu')) $momentoReal = 'almuerzo';

                // Asignamos el valor limpio al platillo para que la vista lo lea correctamente
                $platillo->momento = $momentoReal;
                return $platillo;
            });

        // Contamos cuántos platos hay por cada categoría
        $conteoPlatillos = $platillos->countBy('momento')->all();

        // Preparamos los datos para el carrusel de arriba (Hero)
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
