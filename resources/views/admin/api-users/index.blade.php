<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuarios - FoodPass</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#f4fbe9] text-gray-800">
    <main class="mx-auto max-w-6xl px-4 py-10">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <a href="{{ route('admin.platillos.index') }}" class="text-sm font-semibold text-green-900 hover:underline">Volver al panel</a>
                <h1 class="mt-2 text-3xl font-bold">Usuarios de FoodPass API</h1>
            </div>
            <span class="rounded-full bg-green-100 px-3 py-1 text-sm font-semibold">{{ count($users) }} usuarios</span>
        </div>

        @if(session('success'))
            <p class="mb-4 rounded-lg bg-green-100 p-3 text-green-800">{{ session('success') }}</p>
        @endif

        <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-green-900 text-white">
                    <tr>
                        <th class="p-3">Usuario</th>
                        <th class="p-3">Documento</th>
                        <th class="p-3">Ficha</th>
                        <th class="p-3">Rol</th>
                        <th class="p-3">Estado</th>
                        <th class="p-3">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr class="border-b border-gray-100 align-top">
                            <td class="p-3">
                                <div class="font-semibold">{{ $user['nombre'] ?? '—' }}</div>
                                <div class="text-xs text-gray-500">{{ $user['email'] ?? '—' }}</div>
                            </td>
                            <td class="p-3">{{ $user['documento'] ?? '—' }}</td>
                            <td class="p-3">{{ $user['ficha'] ?? '—' }}</td>
                            <td class="p-3">{{ $user['rol'] ?? '—' }}</td>
                            <td class="p-3">{{ !empty($user['activo']) ? 'Activo' : 'Inactivo' }}</td>
                            <td class="p-3">
                                <form method="POST" action="{{ route('admin.users.update', $user['id']) }}" class="mb-2 grid grid-cols-2 gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input name="nombre" value="{{ $user['nombre'] ?? '' }}" required class="col-span-2 rounded border px-2 py-1" aria-label="Nombre">
                                    <input name="documento" value="{{ $user['documento'] ?? '' }}" class="rounded border px-2 py-1" aria-label="Documento">
                                    <input name="ficha" value="{{ $user['ficha'] ?? '' }}" class="rounded border px-2 py-1" aria-label="Ficha">
                                    <select name="activo" class="rounded border px-2 py-1">
                                        <option value="1" @selected(!empty($user['activo']))>Activo</option>
                                        <option value="0" @selected(empty($user['activo']))>Inactivo</option>
                                    </select>
                                    <button class="rounded bg-green-800 px-3 py-1 font-semibold text-white hover:bg-green-700">Guardar</button>
                                </form>
                                <form method="POST" action="{{ route('admin.users.destroy', $user['id']) }}" onsubmit="return confirm('¿Desactivar este usuario?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-xs font-semibold text-red-700 hover:underline">Desactivar usuario</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-8 text-center text-gray-500">No hay usuarios registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
