<?php

namespace App\Http\Controllers;

use App\Models\Platillo;
use App\Models\Restaurante;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PlatilloController extends Controller
{
    /**
     * Listar exclusivamente los platillos del día.
     * GET /admin/platillos
     */
    public function index(Request $request)
    {
        $query = Platillo::query();

        // Filtro por estado de disponibilidad (1 = disponible, 0 = agotado)
        if ($request->filled('disponible')) {
            $query->where('disponible', (bool) $request->disponible);
        }

        $busqueda = trim((string) $request->input('buscar', ''));
        if ($busqueda === '') {
            $platillos = $query->orderBy('creado_en', 'desc')->paginate(15);
        } else {
            $coincidenciasExactas = (clone $query)->where('nombre', 'like', '%' . $busqueda . '%');

            if ($coincidenciasExactas->exists()) {
                $platillos = $coincidenciasExactas->orderBy('creado_en', 'desc')->paginate(15);
            } else {
                $terminoNormalizado = Str::ascii(Str::lower($busqueda));
                $palabrasBuscadas = array_filter(
                    preg_split('/\s+/', $terminoNormalizado, -1, PREG_SPLIT_NO_EMPTY),
                    fn (string $palabra): bool => strlen($palabra) >= 3
                );

                $candidatos = (clone $query)->orderBy('creado_en', 'desc')->get();
                $coincidencias = $candidatos->filter(function (Platillo $platillo) use ($palabrasBuscadas): bool {
                    $palabrasNombre = preg_split(
                        '/\s+/',
                        Str::ascii(Str::lower($platillo->nombre)),
                        -1,
                        PREG_SPLIT_NO_EMPTY
                    );

                    foreach ($palabrasBuscadas as $palabraBuscada) {
                        $distanciaMaxima = strlen($palabraBuscada) >= 8 ? 2 : 1;
                        $coincide = false;

                        foreach ($palabrasNombre as $palabraNombre) {
                            if (
                                Str::startsWith($palabraNombre, $palabraBuscada)
                                || levenshtein($palabraBuscada, $palabraNombre) <= $distanciaMaxima
                            ) {
                                $coincide = true;
                                break;
                            }
                        }

                        if (! $coincide) {
                            return false;
                        }
                    }

                    return $palabrasBuscadas !== [];
                })->values();

                $pagina = LengthAwarePaginator::resolveCurrentPage();
                $porPagina = 15;
                $platillos = new LengthAwarePaginator(
                    $coincidencias->forPage($pagina, $porPagina)->values(),
                    $coincidencias->count(),
                    $porPagina,
                    $pagina,
                    ['path' => $request->url(), 'query' => $request->query()]
                );
            }
        }

        $totalCount = Platillo::count();
        $dispCount  = Platillo::where('disponible', 1)->count();
        $agotCount  = Platillo::where('disponible', 0)->count();

        return view('admin.platillos.index', compact('platillos', 'totalCount', 'dispCount', 'agotCount'));
    }

    /**
     * Mostrar formulario para agregar un platillo al menú.
     * GET /admin/platillos/create
     */
    public function create()
    {
        return view('admin.platillos.create');
    }

    /**
     * Guardar un platillo con su tiempo de comida.
     * POST /admin/platillos
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio'      => 'required|numeric|min:0.01|max:999999.99',
            'momento'     => 'required|in:desayuno,almuerzo,refrigerio',
            'imagen'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'disponible'  => 'nullable',
        ], [
            'nombre.required'      => 'El nombre del platillo es obligatorio.',
            'descripcion.required' => 'La descripción del platillo es obligatoria.',
            'precio.required'     => 'El precio del platillo es obligatorio.',
            'precio.numeric'      => 'El precio debe ser un valor numérico.',
            'precio.min'          => 'El precio debe ser mayor que cero.',
            'precio.max'          => 'El precio no puede superar $999.999,99.',
            'imagen.image'         => 'El archivo seleccionado debe ser una imagen válida.',
            'imagen.mimes'         => 'La imagen debe ser formato JPG, JPEG, PNG o WEBP.',
            'imagen.max'           => 'La imagen no debe superar los 2MB.',
        ]);

        // Guardar imagen si fue proporcionada
        if ($request->hasFile('imagen')) {
            $validated['imagen'] = $request->file('imagen')->store('platillos', 'public');
        }

        // Determinar estado de disponibilidad (disponible vs agotado)
        $dispInput = $request->input('disponible');
        $validated['disponible'] = !($dispInput === '0' || $dispInput === 'agotado' || $dispInput === false);

        // Campos por defecto de compatibilidad con la base de datos
        $validated['restaurante_id'] = Restaurante::first()?->id ?? 1;
        $validated['categoria_id']   = 1; // Menú del día
        $validated['stock']          = null;

        $platillo = Platillo::create($validated);

        return redirect()
            ->route('admin.platillos.index')
            ->with('success', "Platillo del día \"{$platillo->nombre}\" guardado correctamente.");
    }

    /**
     * Mostrar detalle de un platillo del día.
     * GET /admin/platillos/{platillo}
     */
    public function show(Platillo $platillo)
    {
        return view('admin.platillos.show', compact('platillo'));
    }

    /**
     * Mostrar formulario de edición del platillo.
     * GET /admin/platillos/{platillo}/edit
     */
    public function edit(Platillo $platillo)
    {
        return view('admin.platillos.edit', compact('platillo'));
    }

    /**
     * Actualizar un platillo y su tiempo de comida.
     * PUT/PATCH /admin/platillos/{platillo}
     */
    public function update(Request $request, Platillo $platillo)
    {
        $validated = $request->validate([
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio'      => 'required|numeric|min:0.01|max:999999.99',
            'momento'     => 'required|in:desayuno,almuerzo,refrigerio',
            'imagen'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'disponible'  => 'nullable',
        ], [
            'nombre.required'      => 'El nombre del platillo es obligatorio.',
            'descripcion.required' => 'La descripción del platillo es obligatoria.',
            'precio.required'     => 'El precio del platillo es obligatorio.',
            'precio.numeric'      => 'El precio debe ser un valor numérico.',
            'precio.min'          => 'El precio debe ser mayor que cero.',
            'precio.max'          => 'El precio no puede superar $999.999,99.',
            'imagen.image'         => 'El archivo seleccionado debe ser una imagen válida.',
            'imagen.mimes'         => 'La imagen debe ser formato JPG, JPEG, PNG o WEBP.',
            'imagen.max'           => 'La imagen no debe superar los 2MB.',
        ]);

        // Reemplazar imagen si se subió una nueva
        if ($request->hasFile('imagen')) {
            if ($platillo->imagen && !str_starts_with($platillo->imagen, 'http') && Storage::disk('public')->exists($platillo->imagen)) {
                Storage::disk('public')->delete($platillo->imagen);
            }
            $validated['imagen'] = $request->file('imagen')->store('platillos', 'public');
        }

        // Determinar estado de disponibilidad
        $dispInput = $request->input('disponible');
        $isDisponible = !($dispInput === '0' || $dispInput === 'agotado' || $dispInput === false);

        $platillo->update([
            'nombre'      => $validated['nombre'],
            'descripcion' => $validated['descripcion'],
            'precio'      => $validated['precio'],
            'momento'     => $validated['momento'],
            'imagen'      => $validated['imagen'] ?? $platillo->imagen,
            'disponible'  => $isDisponible,
        ]);

        return redirect()
            ->route('admin.platillos.index')
            ->with('success', "Platillo \"{$platillo->nombre}\" actualizado correctamente.");
    }

    /**
     * Cambiar disponibilidad del platillo (Disponible / Agotado).
     * PATCH /admin/platillos/{platillo}/disponibilidad
     */
    public function toggleDisponibilidad(Request $request, Platillo $platillo)
    {
        if ($request->has('disponible')) {
            $val = $request->input('disponible');
            $platillo->disponible = !($val === '0' || $val === 'agotado' || $val === false);
        } else {
            $platillo->disponible = ! $platillo->disponible;
        }

        $platillo->save();

        $estado = $platillo->disponible ? 'Disponible' : 'Agotado';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success'    => true,
                'disponible' => $platillo->disponible,
                'estado'     => $estado,
                'mensaje'    => "El platillo \"{$platillo->nombre}\" ahora está marcado como {$estado}.",
            ]);
        }

        return back()->with('success', "El platillo \"{$platillo->nombre}\" ahora está marcado como {$estado}.");
    }

    /**
     * Eliminar platillo del día.
     * DELETE /admin/platillos/{platillo}
     */
    public function destroy(Platillo $platillo)
    {
        if ($platillo->imagen && !str_starts_with($platillo->imagen, 'http') && Storage::disk('public')->exists($platillo->imagen)) {
            Storage::disk('public')->delete($platillo->imagen);
        }

        $nombre = $platillo->nombre;
        $platillo->delete();

        return redirect()
            ->route('admin.platillos.index')
            ->with('success', "Platillo \"{$nombre}\" eliminado correctamente.");
    }
}
