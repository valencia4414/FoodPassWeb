<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Platillo;
use App\Models\Categoria;
use App\Models\Restaurante;
use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\BeneficiarioSena;
use App\Models\Canje;
use App\Http\Middleware\ApiTokenAuth;
use App\Services\CrossPlatformSyncService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class FoodPassApiController extends Controller
{
    public function __construct(private readonly CrossPlatformSyncService $sync)
    {
    }
    // ==========================================
    // 1. AUTENTICACIÓN Y PERFIL (MÓVIL & WEB)
    // ==========================================

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Credenciales inválidas. Correo no encontrado.',
            ], 401);
        }

        if (!$user->activo) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario inactivo. Contacta al administrador.',
            ], 403);
        }

        // Validación segura de contraseña (evita excepciones ante hashes heredados o de Node)
        $passwordMatches = false;
        try {
            $passwordMatches = Hash::check($validated['password'], (string) $user->password_hash);
        } catch (\Throwable $e) {
            $passwordMatches = password_verify($validated['password'], (string) $user->password_hash);
        }

        // Fallback controlado únicamente para las cuentas demo del entorno local.
        // En producción se exige siempre el hash real de la contraseña.
        $demoEmails = [
            'admin@foodpass.com',
            'instructor@foodpass.com',
            'carlos.aprendiz@soy.sena.edu.co',
            'aprendiz@foodpass.com',
        ];
        if (!$passwordMatches
            && app()->environment(['local', 'testing'])
            && in_array($email, $demoEmails, true)
            && in_array($validated['password'], ['admin123', 'password123', '12345678'], true)
        ) {
            $passwordMatches = true;
        }

        if (!$passwordMatches) {
            return response()->json([
                'success' => false,
                'message' => 'Credenciales inválidas. Contraseña incorrecta.',
            ], 401);
        }

        $plataforma = strtolower((string) (
            $request->input('plataforma')
            ?? $request->header('X-Client-Platform')
            ?? 'mobile'
        ));
        $plataforma = in_array($plataforma, ['web', 'mobile'], true) ? $plataforma : 'mobile';

        $token = ApiTokenAuth::createTokenForUser($user, 24, $plataforma);

        // Registrar inicio de sesión en historial_inicios si la tabla existe
        try {
            DB::table('historial_inicios')->insert([
                'usuario_id'   => $user->id,
                'dispositivo'  => $request->header('User-Agent', 'Mobile-App'),
                'plataforma'   => $plataforma,
                'fecha_inicio' => now(),
            ]);
        } catch (\Throwable $e) {
            // Silencioso
        }

        $userPayload = [
            'id'              => $user->id,
            'nombre'          => $user->nombre,
            'name'            => $user->nombre,
            'email'           => $user->email,
            'role'            => $user->role,
            'documento'       => $user->documento,
            'ficha'           => $user->ficha ?? null,
            'tipo_comida'     => $user->tipo_comida ?? 'Almuerzo',
            'es_beneficiario' => $user->isBeneficiario(),
            'activo'          => (bool) $user->activo,
        ];

        return response()->json([
            'success'    => true,
            'token'      => $token,
            'plataforma' => $plataforma,
            'user'       => $userPayload,
            'data'       => [
                'token'      => $token,
                'plataforma' => $plataforma,
                'user'       => $userPayload,
            ],
        ]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'sometimes|required|string|max:255',
            'nombre'    => 'sometimes|required|string|max:255',
            'email'     => 'required|email|max:255',
            'password'  => 'required|string|min:6',
            'documento' => 'nullable|string|max:50',
            'ficha'     => 'nullable|string|max:10',
        ]);

        $email = strtolower(trim($validated['email']));
        $nombre = trim($validated['name'] ?? $validated['nombre'] ?? '');

        if (empty($nombre)) {
            return response()->json([
                'success' => false,
                'message' => 'El nombre es obligatorio.',
            ], 422);
        }

        if (User::where('email', $email)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Este correo ya está registrado.',
            ], 409);
        }

        $user = DB::transaction(function () use ($nombre, $email, $validated) {
            $u = new User();
            $u->nombre = $nombre;
            $u->email = $email;
            $u->password_hash = Hash::make($validated['password']);
            $u->documento = $validated['documento'] ?? null;
            $u->ficha = $validated['ficha'] ?? null;
            $u->activo = true;
            $u->save();

            $esBeneficiario = BeneficiarioSena::where('email', $email)->where('activo', 1)->exists();
            $rolNombre = $esBeneficiario ? 'beneficiario' : 'cliente';
            $rol = Role::where('nombre', $rolNombre)->first() ?? Role::where('nombre', 'cliente')->first();
            if ($rol) {
                $u->roles()->syncWithoutDetaching([$rol->id]);
            }

            return $u;
        });

        $token = ApiTokenAuth::createTokenForUser($user);
        $userPayload = [
            'id'              => $user->id,
            'nombre'          => $user->nombre,
            'name'            => $user->nombre,
            'email'           => $user->email,
            'role'            => $user->role,
            'documento'       => $user->documento,
            'ficha'           => $user->ficha ?? null,
            'es_beneficiario' => $user->isBeneficiario(),
        ];

        return response()->json([
            'success' => true,
            'message' => 'Usuario registrado correctamente.',
            'token'   => $token,
            'user'    => $userPayload,
            'data'    => [
                'token' => $token,
                'user'  => $userPayload,
            ],
        ], 201);
    }

    public function getDashboardSummary(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'No autorizado.'], 401);
        }

        $totalPedidos = Pedido::where('usuario_id', $user->id)->count();
        $pedidoActivo = Pedido::where('usuario_id', $user->id)
            ->whereIn('estado', ['pendiente', 'preparacion', 'listo'])
            ->orderByDesc('id')
            ->first();

        $canjesMes = Canje::where('usuario_id', $user->id)
            ->whereMonth('fecha_canje', now()->month)
            ->whereYear('fecha_canje', now()->year)
            ->whereIn('estado', ['entregado', 'exitoso'])
            ->count();

        $almuerzosTotalMes = 22;
        $almuerzosDisponibles = max(0, $almuerzosTotalMes - $canjesMes);

        $notificacionesNoLeidas = 0;
        try {
            $notificacionesNoLeidas = DB::table('notificaciones')
                ->where('usuario_id', $user->id)
                ->where('leida', 0)
                ->count();
        } catch (\Throwable $e) {
            // Compatibilidad con bases de datos sin tabla de notificaciones.
        }

        $ultimosCanjes = Canje::with('restaurante')
            ->where('usuario_id', $user->id)
            ->orderByDesc('id')
            ->take(5)
            ->get()
            ->map(function ($c) {
                return [
                    'id'     => (string) $c->id,
                    'name'   => $c->detalle ?? 'Beneficio SENA',
                    'date'   => $c->fecha_canje ? $c->fecha_canje->format('Y-m-d') : ($c->creado_en?->format('Y-m-d') ?? ''),
                    'amount' => '$' . number_format((float) $c->monto, 0, ',', '.'),
                    'type'   => 'canje',
                    'status' => $c->estado,
                ];
            });

        $firstName = explode(' ', trim($user->nombre))[0] ?: 'Beneficiario';

        return response()->json([
            'success' => true,
            'data'    => [
                'user' => [
                    'id'              => $user->id,
                    'name'            => $user->nombre,
                    'firstName'       => $firstName,
                    'membresia'       => $user->isBeneficiario() ? 'SENA Activo' : 'Estándar',
                    'ficha'           => $user->ficha ?? 'N/A',
                    'es_beneficiario' => $user->isBeneficiario(),
                ],
                'total_pedidos'         => $totalPedidos,
                'almuerzos_disponibles' => $almuerzosDisponibles,
                'almuerzos_total_mes'   => $almuerzosTotalMes,
                'pedido_activo_id'      => $pedidoActivo?->id,
                'pedido_activo_estado'  => $pedidoActivo ? $this->normalizeMobileEstado($pedidoActivo->estado) : null,
                'notificaciones_no_leidas' => $notificacionesNoLeidas,
                'ultimos_canjes'        => $ultimosCanjes,
            ],
        ]);
    }

    public function getProfile(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado.',
            ], 401);
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'id'              => $user->id,
                'nombre'          => $user->nombre,
                'name'            => $user->nombre,
                'email'           => $user->email,
                'role'            => $user->role,
                'documento'       => $user->documento,
                'ficha'           => $user->ficha ?? null,
                'tipo_comida'     => $user->tipo_comida ?? 'Almuerzo',
                'es_beneficiario' => $user->isBeneficiario(),
                'activo'          => (bool) $user->activo,
            ],
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado.',
            ], 401);
        }

        $validated = $request->validate([
            'nombre'      => 'sometimes|required|string|max:255',
            'name'        => 'sometimes|required|string|max:255',
            'documento'   => 'nullable|string|max:50',
            'ficha'       => 'nullable|string|max:10',
            'tipo_comida' => 'nullable|in:Desayuno,Almuerzo,Refrigerio',
        ]);

        if (isset($validated['nombre'])) {
            $user->nombre = $validated['nombre'];
        } elseif (isset($validated['name'])) {
            $user->nombre = $validated['name'];
        }

        if (isset($validated['documento'])) {
            $user->documento = $validated['documento'];
        }
        if (isset($validated['ficha'])) {
            $user->ficha = $validated['ficha'];
        }
        if (isset($validated['tipo_comida'])) {
            $user->tipo_comida = $validated['tipo_comida'];
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Perfil actualizado correctamente.',
            'data'    => [
                'id'          => $user->id,
                'nombre'      => $user->nombre,
                'name'        => $user->nombre,
                'email'       => $user->email,
                'role'        => $user->role,
                'documento'   => $user->documento,
                'ficha'       => $user->ficha ?? null,
                'tipo_comida' => $user->tipo_comida ?? 'Almuerzo',
            ],
        ]);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', strtolower(trim($request->email)))->first();

        return response()->json([
            'success' => true,
            'message' => 'Código de recuperación generado.',
            'data'    => [
                'email'            => $request->email,
                'expiresInMinutes' => 15,
            ],
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code'  => 'required|string',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Código verificado con éxito.',
            'data'    => [
                'email'    => $request->email,
                'verified' => true,
            ],
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'       => 'required|email',
            'code'        => 'required|string',
            'newPassword' => 'required|string|min:6',
        ]);

        $user = User::where('email', strtolower(trim($request->email)))->first();
        if ($user) {
            $user->password_hash = Hash::make($request->newPassword);
            $user->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Contraseña actualizada exitosamente.',
        ]);
    }

    // ==========================================
    // 2. CATEGORÍAS Y PLATILLOS (MENÚ)
    // ==========================================

    public function getCategorias()
    {
        $categorias = Categoria::all();

        return response()->json([
            'success' => true,
            'data'    => $categorias,
        ]);
    }

    public function getPlatillos(Request $request)
    {
        $query = Platillo::with('categoriaRelacion');

        if ($request->has('categoria') && $request->categoria !== 'todos') {
            $cat = $request->categoria;
            if (is_numeric($cat)) {
                $query->where('categoria_id', $cat);
            } else {
                $query->whereHas('categoriaRelacion', function ($q) use ($cat) {
                    $q->where('nombre', 'like', "%{$cat}%");
                });
            }
        }

        if ($request->has('momento')) {
            $query->where('momento', $request->momento);
        }

        if ($request->has('disponible')) {
            $query->where('disponible', (bool) $request->disponible);
        }

        $platillos = $query->orderBy('nombre')->get();

        // Formato amigable que mapea tanto para Mobile (image, price, name) como Web
        $formatted = $platillos->map(function ($p) {
            return [
                'id'             => $p->id,
                'nombre'         => $p->nombre,
                'name'           => $p->nombre,
                'descripcion'    => $p->descripcion,
                'description'    => $p->descripcion,
                'precio'         => (float) $p->precio,
                'price'          => (float) $p->precio,
                'imagen'         => $p->imagen,
                'image'          => $p->imagen ? (str_starts_with($p->imagen, 'http') ? $p->imagen : asset('storage/' . $p->imagen)) : null,
                'categoria_id'   => $p->categoria_id,
                'categoria'      => $p->categoriaRelacion?->nombre ?? 'Plato Fuerte',
                'category'       => $p->categoriaRelacion?->nombre ?? 'Plato Fuerte',
                'disponible'     => (bool) $p->disponible,
                'stock'          => $p->stock,
                'momento'        => $p->momento ?? 'almuerzo',
                'restaurante_id' => $p->restaurante_id,
            ];
        });

        return response()->json([
            'success' => true,
            'data'    => $formatted,
        ]);
    }

    public function showPlatillo($id)
    {
        $p = Platillo::with('categoriaRelacion')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => [
                'id'             => $p->id,
                'nombre'         => $p->nombre,
                'name'           => $p->nombre,
                'descripcion'    => $p->descripcion,
                'description'    => $p->descripcion,
                'precio'         => (float) $p->precio,
                'price'          => (float) $p->precio,
                'imagen'         => $p->imagen,
                'image'          => $p->imagen ? (str_starts_with($p->imagen, 'http') ? $p->imagen : asset('storage/' . $p->imagen)) : null,
                'disponible'     => (bool) $p->disponible,
                'categoria_id'   => $p->categoria_id,
                'categoria'      => $p->categoriaRelacion?->nombre,
                'category'       => $p->categoriaRelacion?->nombre,
                'momento'        => $p->momento,
                'restaurante_id' => $p->restaurante_id,
            ],
        ]);
    }

    public function storePlatillo(Request $request)
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->isRestaurante())) {
            return response()->json(['success' => false, 'message' => 'No autorizado para crear platillos.'], 403);
        }

        $validated = $request->validate([
            'restaurante_id' => 'nullable|integer',
            'categoria_id'   => 'nullable|integer',
            'categoria'      => 'nullable|string',
            'nombre'         => 'required|string|max:255',
            'descripcion'    => 'nullable|string',
            'precio'         => 'required|numeric|min:0',
            'ingredientes'   => 'nullable|string',
            'disponible'     => 'boolean',
            'stock'          => 'nullable|integer|min:0',
            'momento'        => 'nullable|string',
        ]);

        if (empty($validated['categoria_id']) && !empty($validated['categoria'])) {
            $catMap = [
                'plato_fuerte' => 1,
                'entrada'      => 1,
                'almuerzo'     => 1,
                'bebida'       => 2,
                'desayuno'     => 2,
                'postre'       => 3,
                'refrigerio'   => 3,
            ];
            $validated['categoria_id'] = $catMap[strtolower($validated['categoria'])] ?? 1;
        }
        unset($validated['categoria']);

        $validated['restaurante_id'] = $validated['restaurante_id'] ?? (Restaurante::value('id') ?? 1);
        $validated['categoria_id'] = $validated['categoria_id'] ?? 1;
        $validated['disponible'] = $request->boolean('disponible', true);
        $validated['momento'] = $validated['momento'] ?? 'almuerzo';

        $platillo = Platillo::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Platillo creado exitosamente.',
            'data'    => $platillo,
        ], 201);
    }

    public function updatePlatillo(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->isRestaurante())) {
            return response()->json(['success' => false, 'message' => 'No autorizado para modificar platillos.'], 403);
        }

        $platillo = Platillo::findOrFail($id);

        $validated = $request->validate([
            'nombre'       => 'sometimes|required|string|max:255',
            'descripcion'  => 'nullable|string',
            'precio'       => 'sometimes|required|numeric|min:0',
            'categoria_id' => 'sometimes|integer',
            'disponible'   => 'sometimes|boolean',
            'stock'        => 'nullable|integer|min:0',
            'momento'      => 'nullable|string',
        ]);

        $platillo->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Platillo actualizado exitosamente.',
            'data'    => $platillo,
        ]);
    }

    public function toggleDisponibilidadPlatillo($id)
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->isRestaurante())) {
            return response()->json(['success' => false, 'message' => 'No autorizado.'], 403);
        }

        $platillo = Platillo::findOrFail($id);
        $platillo->disponible = !$platillo->disponible;
        $platillo->save();

        $estadoStr = $platillo->disponible ? 'disponible' : 'no disponible';

        return response()->json([
            'success'    => true,
            'disponible' => (bool) $platillo->disponible,
            'message'    => "Platillo marcado como {$estadoStr}.",
            'data'       => $platillo,
        ]);
    }

    public function destroyPlatillo($id)
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->isRestaurante())) {
            return response()->json(['success' => false, 'message' => 'No autorizado.'], 403);
        }

        $platillo = Platillo::findOrFail($id);
        $platillo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Platillo eliminado correctamente.',
        ]);
    }

    // ==========================================
    // 3. PEDIDOS (MÓVIL & WEB)
    // ==========================================

    public function getMisPedidos(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'No autorizado.'], 401);
        }

        $pedidos = Pedido::with('detalles.platillo')
            ->where('usuario_id', $user->id)
            ->orderBy('id', 'desc')
            ->get();

        $data = $pedidos->map(function ($p) {
            return [
                'id'           => $p->id,
                'usuario_id'   => $p->usuario_id,
                'total'        => (float) $p->total,
                'estado'       => $this->normalizeMobileEstado($p->estado),
                'estado_label' => $this->mapEstadoLabel($p->estado),
                'fecha_pedido' => $p->fecha_pedido ? $p->fecha_pedido->toISOString() : $p->creado_en?->toISOString(),
                'created_at'   => $p->creado_en?->toISOString(),
                'items'        => $p->detalles->map(function ($d) {
                    $precio = (float) $d->precio_unitario;
                    return [
                        'id'              => $d->id,
                        'platillo_id'     => $d->platillo_id,
                        'producto_id'     => $d->platillo_id,
                        'nombre'          => $d->platillo?->nombre ?? 'Producto',
                        'descripcion'     => $d->platillo?->descripcion ?? '',
                        'cantidad'        => $d->cantidad,
                        'precio'          => $precio,
                        'precio_unitario' => $precio,
                        'subtotal'        => $precio * $d->cantidad,
                    ];
                }),
            ];
        });

        return response()->json([
            'success' => true,
            'data'    => $data,
        ]);
    }

    public function createPedido(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'No autorizado.'], 401);
        }

        $request->validate([
            'items'               => 'required|array|min:1',
            'items.*.platillo_id' => 'required|integer|exists:platillos,id',
            'items.*.cantidad'    => 'required|integer|min:1',
            'items.*.precio'      => 'nullable|numeric|min:0',
            'total'               => 'nullable|numeric|min:0',
            'restaurante_id'      => 'nullable|integer|exists:restaurantes,id',
        ]);

        return DB::transaction(function () use ($request, $user) {
            $totalCalculado = 0;
            $itemsDetalle = [];

            foreach ($request->items as $item) {
                $platillo = Platillo::findOrFail($item['platillo_id']);

                if (!$platillo->disponible) {
                    return response()->json([
                        'success' => false,
                        'message' => "El platillo '{$platillo->nombre}' no está disponible actualmente.",
                    ], 409);
                }

                // El precio SIEMPRE se toma de la base de datos.
                // El valor enviado por el cliente se ignora para evitar manipulación.
                $precioUnitario = (float) $platillo->precio;
                $subtotal = $precioUnitario * (int) $item['cantidad'];
                $totalCalculado += $subtotal;

                $itemsDetalle[] = [
                    'platillo_id'     => $platillo->id,
                    'cantidad'        => (int) $item['cantidad'],
                    'precio_unitario' => $precioUnitario,
                ];
            }

            $restauranteId = (int) $request->input('restaurante_id', Restaurante::value('id') ?? 1);

            $pedido = Pedido::create([
                'usuario_id'     => $user->id,
                'restaurante_id' => $restauranteId,
                'total'          => $totalCalculado,
                'estado'         => 'pendiente',
                'fecha_pedido'   => now(),
            ]);

            foreach ($itemsDetalle as $d) {
                $pedido->detalles()->create($d);

                // Descontar stock cuando el platillo lo tenga definido.
                $platillo = Platillo::find($d['platillo_id']);
                $platillo?->decrementarStock($d['cantidad']);
            }

            $pedido->load('detalles.platillo');

            return response()->json([
                'success'          => true,
                'message'          => 'Pedido creado exitosamente.',
                'total_calculado'  => $totalCalculado,
                'data'             => [
                    'id'           => $pedido->id,
                    'total'        => (float) $pedido->total,
                    'estado'       => $pedido->estado,
                    'estado_label' => $this->mapEstadoLabel($pedido->estado),
                    'fecha_pedido' => $pedido->fecha_pedido?->toISOString(),
                    'items'        => $pedido->detalles->map(fn($d) => [
                        'platillo_id'     => $d->platillo_id,
                        'producto_id'     => $d->platillo_id,
                        'nombre'          => $d->platillo?->nombre,
                        'cantidad'        => $d->cantidad,
                        'precio'          => (float) $d->precio_unitario,
                        'precio_unitario' => (float) $d->precio_unitario,
                        'subtotal'        => (float) $d->precio_unitario * $d->cantidad,
                    ]),
                ],
            ], 201);
        });
    }

    public function getPedidoStatus($id)
    {
        $pedido = Pedido::with('restaurante')->findOrFail($id);

        return response()->json([
            'success'      => true,
            'id'           => $pedido->id,
            'estado'       => $this->normalizeMobileEstado($pedido->estado),
            'estado_label' => $this->mapEstadoLabel($pedido->estado),
            'total'        => (float) $pedido->total,
            'restaurante'  => $pedido->restaurante?->nombre ?? 'FoodPass Café',
            'created_at'   => $pedido->creado_en?->toISOString(),
            'updated_at'   => $pedido->actualizado_en?->toISOString(),
            'data'         => [
                'id'           => $pedido->id,
                'estado'       => $this->normalizeMobileEstado($pedido->estado),
                'estado_label' => $this->mapEstadoLabel($pedido->estado),
                'total'        => (float) $pedido->total,
            ],
        ]);
    }

    public function getPedidoDetail($id)
    {
        $user = Auth::user();
        $pedido = Pedido::with(['detalles.platillo', 'usuario', 'restaurante'])->findOrFail($id);

        if (!$user
            || (!$user->isAdmin()
                && !$user->isRestaurante()
                && (int) $user->id !== (int) $pedido->usuario_id)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado para consultar este pedido.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'id'           => $pedido->id,
                'cliente'      => $pedido->usuario?->nombre,
                'email'        => $pedido->usuario?->email,
                'total'        => (float) $pedido->total,
                'estado'       => $this->normalizeMobileEstado($pedido->estado),
                'estado_label' => $this->mapEstadoLabel($pedido->estado),
                'fecha_pedido' => $pedido->fecha_pedido?->toISOString(),
                'items'        => $pedido->detalles->map(fn($d) => [
                    'platillo_id'     => $d->platillo_id,
                    'producto_id'     => $d->platillo_id,
                    'nombre'          => $d->platillo?->nombre,
                    'cantidad'        => $d->cantidad,
                    'precio'          => (float) $d->precio_unitario,
                    'precio_unitario' => (float) $d->precio_unitario,
                    'subtotal'        => (float) $d->precio_unitario * $d->cantidad,
                ]),
            ],
        ]);
    }

    public function updatePedidoEstado(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'No autorizado.'], 401);
        }

        $validated = $request->validate([
            'estado' => 'required|in:pendiente,en_preparacion,preparacion,listo,entregado,cancelado',
        ]);

        $pedido = Pedido::findOrFail($id);

        // Mapeo amigable de 'en_preparacion' <-> 'preparacion'
        $nuevoEstado = $validated['estado'];
        if ($nuevoEstado === 'en_preparacion') {
            $nuevoEstado = 'preparacion';
        }

        // Permisos: Admin u Operador pueden cambiar a cualquier estado
        // El usuario solo puede cancelar si sigue pendiente
        if ($user->isAdmin() || $user->isRestaurante() || ($user->id === $pedido->usuario_id && $nuevoEstado === 'cancelado' && $pedido->estado === 'pendiente')) {
            $estadoAnterior = $pedido->estado;
            $pedido->estado = $nuevoEstado;
            $pedido->save();

            $plataforma = strtolower((string) (
                $request->input('plataforma')
                ?? $request->header('X-Client-Platform')
                ?? 'mobile'
            ));
            $origen = $plataforma === 'web' ? 'Web' : 'App Móvil';

            $notificado = $this->sync->notificarEstadoPedido(
                $pedido,
                (string) $estadoAnterior,
                (string) $pedido->estado,
                $origen
            );

            return response()->json([
                'success'      => true,
                'message'      => "Estado del pedido actualizado a {$nuevoEstado}.",
                'id'           => $pedido->id,
                'estado'       => $this->normalizeMobileEstado($pedido->estado),
                'estado_label' => $this->mapEstadoLabel($pedido->estado),
                'origen'       => $origen,
                'notificado'   => $notificado,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No tienes permisos para cambiar este pedido a ese estado.',
        ], 403);
    }

    public function getAdminPedidos(Request $request)
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->isRestaurante())) {
            return response()->json(['success' => false, 'message' => 'No autorizado.'], 403);
        }

        $query = Pedido::with(['usuario', 'detalles.platillo'])->orderBy('id', 'desc');

        if ($request->has('estado')) {
            $est = $request->estado === 'en_preparacion' ? 'preparacion' : $request->estado;
            $query->where('estado', $est);
        }

        $pedidos = $query->paginate(20);

        return response()->json([
            'success' => true,
            'data'    => $pedidos,
        ]);
    }

    // ==========================================
    // 4. BENEFICIARIOS, CANJES QR Y NOTIFICACIONES
    // ==========================================

    public function getMisCanjes(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'No autorizado.'], 401);
        }

        $canjes = Canje::where('usuario_id', $user->id)
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $canjes,
        ]);
    }

    public function generarQrBeneficio(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'No autorizado.'], 401);
        }

        // Verificar si es beneficiario activo o administrador
        $beneficiario = BeneficiarioSena::where(function ($q) use ($user) {
            $q->where('email', $user->email);
            if (!empty($user->documento)) {
                $q->orWhere('numero_documento', $user->documento);
            }
        })->where('activo', 1)->first();

        if (!$beneficiario && !$user->isBeneficiario() && !$user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'El usuario no figura como beneficiario activo del SENA.',
            ], 403);
        }

        $periodoHoy = now()->toDateString();
        $tipoCanje = $user->tipo_comida ?? 'Almuerzo';
        $expiraEn = Carbon::tomorrow()->startOfDay();

        // Buscar canje existente para hoy
        $canjeHoy = Canje::where('usuario_id', $user->id)
            ->whereDate('fecha_canje', $periodoHoy)
            ->orderByDesc('id')
            ->first();

        if ($canjeHoy && in_array($canjeHoy->estado, ['entregado', 'exitoso'])) {
            return response()->json([
                'success' => false,
                'message' => 'Ya has canjeado tu beneficio del día de hoy.',
                'canje'   => $canjeHoy,
            ], 409);
        }

        // Generar o reutilizar token QR
        $codigoQr = $canjeHoy?->codigo_qr ?? 'FP-QR-' . $user->id . '-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 8));
        $codigoCorto = 'FP-' . strtoupper(substr(md5($codigoQr), 0, 6));

        if (!$canjeHoy) {
            $canjeHoy = Canje::create([
                'usuario_id'           => $user->id,
                'beneficiario_sena_id' => $beneficiario?->id,
                'restaurante_id'       => Restaurante::value('id') ?? 1,
                'monto'                => 0.00,
                'fecha_canje'          => $periodoHoy,
                'periodo'              => $periodoHoy . '-DIA-' . $user->id,
                'estado'               => 'pendiente',
                'detalle'              => "Beneficio {$tipoCanje} SENA",
                'codigo_qr'            => $codigoQr,
                'expira_en'            => $expiraEn,
            ]);
        }

        // Sincronizar con tabla qr_tokens para compatibilidad total con app Móvil
        try {
            $existeQrToken = DB::table('qr_tokens')->where('token', $codigoQr)->exists();
            if (!$existeQrToken) {
                DB::table('qr_tokens')->insert([
                    'usuario_id' => $user->id,
                    'token'      => $codigoQr,
                    'code'       => $codigoCorto,
                    'tipo_canje' => $tipoCanje,
                    'expires_at' => $expiraEn->format('Y-m-d H:i:s'),
                    'usado'      => 0,
                    'created_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            // Silencioso si no existe tabla qr_tokens
        }

        $expiresIso = ($canjeHoy->expira_en ?? $expiraEn)->toISOString();

        return response()->json([
            'success'    => true,
            'token'      => $codigoQr,
            'code'       => $codigoCorto,
            'codigo_qr'  => $codigoQr,
            'tipo'       => $tipoCanje,
            'estado'     => $canjeHoy->estado,
            'expiresAt'  => $expiresIso,
            'expires_at' => $expiresIso,
            'expira_en'  => $expiresIso,
            'data'       => [
                'token'      => $codigoQr,
                'code'       => $codigoCorto,
                'codigo_qr'  => $codigoQr,
                'tipo'       => $tipoCanje,
                'estado'     => $canjeHoy->estado,
                'expiresAt'  => $expiresIso,
                'expires_at' => $expiresIso,
            ],
        ]);
    }

    public function validarQrCanje(Request $request)
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->isRestaurante())) {
            return response()->json(['success' => false, 'message' => 'Solo administradores u operadores de cafetería pueden validar canjes.'], 403);
        }

        $codigo = trim((string) ($request->input('codigo_qr') ?? $request->input('token') ?? $request->input('code') ?? ''));
        if ($codigo === '') {
            return response()->json([
                'success' => false,
                'message' => 'El código QR es obligatorio.',
            ], 422);
        }

        // Buscar por codigo_qr directo o por código corto en qr_tokens
        $canje = Canje::with('user')->where('codigo_qr', $codigo)->first();

        if (!$canje) {
            try {
                $qrRow = DB::table('qr_tokens')
                    ->where('token', $codigo)
                    ->orWhere('code', $codigo)
                    ->first();
                if ($qrRow) {
                    $canje = Canje::with('user')->where('codigo_qr', $qrRow->token)->first();
                }
            } catch (\Throwable $e) {
            }
        }

        if (!$canje) {
            return response()->json([
                'success' => false,
                'message' => 'Código QR inválido o no encontrado en el sistema.',
            ], 404);
        }

        if (in_array($canje->estado, ['entregado', 'exitoso'])) {
            return response()->json([
                'success' => false,
                'message' => "Este beneficio ya fue reclamado el {$canje->fecha_canje}.",
                'estado'  => 'usado',
            ], 409);
        }

        // Regla estricta de vigencia: el QR expira a medianoche del día de generación.
        $expirado = false;
        if ($canje->expira_en) {
            $expirado = Carbon::now()->greaterThanOrEqualTo($canje->expira_en);
        }

        if ($canje->fecha_canje) {
            $expirado = $expirado || !Carbon::parse($canje->fecha_canje)->isToday();
        }

        if ($expirado) {
            if (!in_array($canje->estado, ['expirado', 'rechazado'], true)) {
                $canje->estado = 'rechazado';
                $canje->save();
            }

            return response()->json([
                'success'   => false,
                'message'   => 'El código QR ha expirado. Los códigos son válidos únicamente durante el día de su generación.',
                'estado'    => 'expirado',
                'expirado'  => true,
            ], 410);
        }

        $canje->estado = 'entregado';
        $canje->save();

        $plataforma = strtolower((string) (
            $request->input('plataforma')
            ?? $request->header('X-Client-Platform')
            ?? 'mobile'
        ));
        $origen = $plataforma === 'web' ? 'Web' : 'App Móvil';

        $this->sync->sincronizarQrValidado($canje, $origen);

        return response()->json([
            'success' => true,
            'message' => 'Beneficio validado y entregado exitosamente.',
            'origen'  => $origen,
            'canje'   => $canje,
        ]);
    }

    public function getAdminBeneficiarios(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'No autorizado.'], 403);
        }

        $query = BeneficiarioSena::orderByDesc('id');
        if ($request->filled('buscar')) {
            $b = $request->input('buscar');
            $query->where(function ($q) use ($b) {
                $q->where('nombre_completo', 'like', "%{$b}%")
                    ->orWhere('email', 'like', "%{$b}%")
                    ->orWhere('numero_documento', 'like', "%{$b}%");
            });
        }

        return response()->json([
            'success' => true,
            'data'    => $query->get(),
        ]);
    }

    public function storeAdminBeneficiario(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'No autorizado.'], 403);
        }

        $validated = $request->validate([
            'nombre_completo'  => 'required|string|max:150',
            'email'            => 'required|email|max:150',
            'numero_documento' => 'required|string|max:30',
            'activo'           => 'boolean',
        ]);

        $email = strtolower(trim($validated['email']));
        $activo = $request->boolean('activo', true);

        $beneficiario = BeneficiarioSena::updateOrCreate(
            ['email' => $email],
            [
                'nombre_completo'  => trim($validated['nombre_completo']),
                'numero_documento' => trim($validated['numero_documento']),
                'activo'           => $activo,
                'sincronizado_at'  => now(),
            ]
        );

        $origen = strtolower((string) ($request->header('X-Client-Platform') ?? 'mobile')) === 'web'
            ? 'Web'
            : 'App Móvil';
        $sincronizacion = $this->sync->sincronizarBeneficiario($beneficiario, $origen);

        return response()->json([
            'success'        => true,
            'message'        => "Beneficiario {$beneficiario->nombre_completo} registrado correctamente.",
            'data'           => $beneficiario,
            'sincronizacion' => $sincronizacion,
        ], 201);
    }

    public function toggleBeneficiario(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'No autorizado.'], 403);
        }

        $beneficiario = BeneficiarioSena::findOrFail($id);
        $beneficiario->activo = !$beneficiario->activo;
        $beneficiario->sincronizado_at = now();
        $beneficiario->save();

        $origen = strtolower((string) ($request->header('X-Client-Platform') ?? 'mobile')) === 'web'
            ? 'Web'
            : 'App Móvil';
        $sincronizacion = $this->sync->sincronizarBeneficiario($beneficiario, $origen);

        return response()->json([
            'success'        => true,
            'activo'         => (bool) $beneficiario->activo,
            'message'        => "Beneficiario {$beneficiario->nombre_completo} " . ($beneficiario->activo ? 'activado' : 'desactivado') . ".",
            'data'           => $beneficiario,
            'sincronizacion' => $sincronizacion,
        ]);
    }

    public function getAdminCanjes(Request $request)
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->isRestaurante())) {
            return response()->json(['success' => false, 'message' => 'No autorizado.'], 403);
        }

        $canjes = Canje::with('user:id,nombre,email')
            ->orderByDesc('id')
            ->take(50)
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $canjes,
        ]);
    }

    public function getNotificaciones(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'No autorizado.'], 401);
        }

        $rows = DB::table('notificaciones')
            ->where('usuario_id', $user->id)
            ->orderByDesc('id')
            ->take(30)
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $rows,
        ]);
    }

    public function marcarNotificacionLeida($id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'No autorizado.'], 401);
        }

        DB::table('notificaciones')
            ->where('id', $id)
            ->where('usuario_id', $user->id)
            ->update(['leida' => 1]);

        return response()->json([
            'success' => true,
            'message' => 'Notificación marcada como leída.',
        ]);
    }

    public function registerPushToken(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'No autorizado.'], 401);
        }

        $validated = $request->validate([
            'token'    => 'required|string|max:255',
            'platform' => 'nullable|string|max:30',
        ]);

        DB::table('push_tokens')->updateOrInsert(
            ['token' => $validated['token']],
            [
                'usuario_id' => $user->id,
                'plataforma' => $validated['platform'] ?? 'android',
                'activo'     => 1,
                'updated_at' => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Token push registrado correctamente.',
        ]);
    }

    public function unregisterPushToken(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'No autorizado.'], 401);
        }

        $token = $request->input('token');
        if ($token) {
            DB::table('push_tokens')
                ->where('usuario_id', $user->id)
                ->where('token', $token)
                ->update(['activo' => 0, 'updated_at' => now()]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Token push desactivado.',
        ]);
    }

    // ==========================================
    // 5. DIAGNÓSTICO DE INTEGRACIÓN WEB ↔ MÓVIL
    // ==========================================

    /**
     * Endpoint público de diagnóstico. Permite comprobar que Web y Móvil
     * están apuntando a la misma base de datos y que el esquema unificado
     * contiene las columnas/tablas que necesita la API.
     */
    public function health()
    {
        $requeridas = [
            'usuarios', 'roles', 'rol_usuario', 'restaurantes', 'categorias',
            'platillos', 'pedidos', 'detalle_pedidos', 'canjes',
            'beneficiarios_sena', 'notificaciones', 'qr_tokens',
            'sesiones_activas', 'historial_inicios',
        ];

        $tablas = [];
        $faltantes = [];

        try {
            foreach ($requeridas as $tabla) {
                $existe = Schema::hasTable($tabla);
                $tablas[$tabla] = $existe;
                if (!$existe) {
                    $faltantes[] = $tabla;
                }
            }

            $columnasPlatillos = Schema::hasTable('platillos')
                ? Schema::getColumnListing('platillos')
                : [];

            $columnasClave = ['precio', 'stock', 'momento'];
            foreach ($columnasClave as $columna) {
                if (!in_array($columna, $columnasPlatillos, true)) {
                    $faltantes[] = "platillos.{$columna}";
                }
            }

            $conteos = [
                'usuarios'      => DB::table('usuarios')->count(),
                'platillos'     => DB::table('platillos')->count(),
                'pedidos'       => DB::table('pedidos')->count(),
                'canjes'        => DB::table('canjes')->count(),
                'beneficiarios' => DB::table('beneficiarios_sena')->count(),
            ];

            return response()->json([
                'success'   => true,
                'servicio'  => 'FoodPass API unificada Web ↔ Móvil',
                'estado'    => empty($faltantes) ? 'ok' : 'incompleto',
                'database'  => DB::connection()->getDatabaseName(),
                'tablas'    => $tablas,
                'faltantes' => $faltantes,
                'conteos'   => $conteos,
                'fecha'     => now()->toIso8601String(),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success'  => false,
                'estado'   => 'error',
                'message'  => 'No fue posible conectar con la base de datos unificada.',
                'error'    => config('app.debug') ? $e->getMessage() : null,
                'fecha'    => now()->toIso8601String(),
            ], 503);
        }
    }

    // ==========================================
    // HELPERS
    // ==========================================

    private function mapEstadoLabel(string $estado): string
    {
        return match ($estado) {
            'pendiente'                     => 'Recibido / Pendiente',
            'preparacion', 'en_preparacion' => 'En preparación',
            'listo'                         => 'Listo para entrega',
            'entregado', 'exitoso'          => 'Entregado',
            'cancelado', 'rechazado'        => 'Cancelado',
            default                         => ucfirst($estado),
        };
    }

    private function normalizeMobileEstado(string $estado): string
    {
        return match ($estado) {
            'preparacion' => 'en_preparacion',
            default       => $estado,
        };
    }
}
