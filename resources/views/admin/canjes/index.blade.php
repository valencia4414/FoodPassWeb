<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Canjes - Cafetería SENA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: "class" }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #E8F7D4; color: #121f05; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    @include('partials.sidebar')

    <div class="ml-64 flex-1 flex flex-col h-screen overflow-hidden">

        <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 shrink-0 z-10 shadow-sm">
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 rounded-full bg-[#283E16] text-white text-xs font-bold uppercase tracking-wider">Administración</span>
                <h1 class="text-base font-bold text-[#283E16]">Canjes Registrados en la Cafetería</h1>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('admin.canjes') }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ !$estado ? 'bg-[#283E16] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">Todos</a>
                <a href="{{ route('admin.canjes', ['estado' => 'pendiente']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ strtolower((string)$estado) === 'pendiente' ? 'bg-[#F97F2D] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">Pendientes</a>
                <a href="{{ route('admin.canjes', ['estado' => 'exitoso']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ strtolower((string)$estado) === 'exitoso' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">Redimidos</a>
                <a href="{{ route('admin.canjes', ['estado' => 'expirado']) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ strtolower((string)$estado) === 'expirado' ? 'bg-rose-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">Expirados</a>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 lg:p-8">
            <div class="max-w-7xl mx-auto space-y-6 pb-16">

                @if(session('success'))
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-xs font-bold flex items-center gap-2 shadow-sm">
                        <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-gray-50 text-gray-500 uppercase border-b border-gray-200 text-[11px]">
                                    <th class="py-3.5 px-6 font-bold">No. Canje</th>
                                    <th class="py-3.5 px-6 font-bold">Aprendiz / Correo</th>
                                    <th class="py-3.5 px-6 font-bold">Fecha / Hora</th>
                                    <th class="py-3.5 px-6 font-bold">Sede</th>
                                    <th class="py-3.5 px-6 font-bold">Estado Actual</th>
                                    <th class="py-3.5 px-6 font-bold text-right">Cambiar Estado</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($canjes as $c)
                                    @php
                                        $estadoNormalizado = strtolower((string)$c->estado);
                                        $badges = [
                                            'pendiente' => 'bg-amber-100 text-amber-800',
                                            'exitoso'   => 'bg-emerald-100 text-emerald-800',
                                            'entregado' => 'bg-emerald-100 text-emerald-800',
                                            'expirado'  => 'bg-rose-100 text-rose-800',
                                            'rechazado' => 'bg-rose-100 text-rose-800',
                                        ];
                                    @endphp
                                    <tr class="hover:bg-gray-50/70 transition-colors">
                                        <td class="py-3.5 px-6 font-bold text-gray-900">
                                            #FP-{{ str_pad($c->id, 4, '0', STR_PAD_LEFT) }}
                                        </td>
                                        <td class="py-3.5 px-6">
                                            <p class="font-bold text-gray-900">{{ $c->user->nombre ?? 'Usuario' }}</p>
                                            <p class="text-gray-400 text-[11px]">{{ $c->user->email ?? '' }}</p>
                                        </td>
                                        <td class="py-3.5 px-6 text-gray-600">
                                            {{ $c->creado_en ? \Carbon\Carbon::parse($c->creado_en)->format('d/m/Y H:i') : 'N/A' }}
                                        </td>
                                        <td class="py-3.5 px-6 text-gray-700 font-semibold">
                                            {{ $c->restaurante->nombre ?? 'Sena Salomia' }}
                                        </td>
                                        <td class="py-3.5 px-6">
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase {{ $badges[$estadoNormalizado] ?? 'bg-gray-100 text-gray-800' }}">
                                                {{ $c->estado }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-6 text-right">
                                            <form action="{{ route('admin.canjes.estado', $c->id) }}" method="POST" class="inline-flex items-center gap-1.5">
                                                @csrf
                                                @method('PATCH')
                                                <select name="estado" onchange="this.form.submit()" class="text-xs px-2.5 py-1.5 rounded-xl border border-gray-300 bg-white font-medium focus:outline-none focus:border-[#F97F2D] shadow-sm">
                                                    <option value="pendiente" {{ $estadoNormalizado === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                                    <option value="exitoso"   {{ in_array($estadoNormalizado, ['exitoso']) ? 'selected' : '' }}>Redimido</option>
                                                    <option value="entregado" {{ $estadoNormalizado === 'entregado' ? 'selected' : '' }}>Entregado</option>
                                                    <option value="expirado"  {{ $estadoNormalizado === 'expirado' ? 'selected' : '' }}>Expirado</option>
                                                    <option value="rechazado" {{ $estadoNormalizado === 'rechazado' ? 'selected' : '' }}>Rechazado</option>
                                                </select>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-12 text-center text-gray-400">
                                            No hay canjes registrados en este momento.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($canjes->hasPages())
                        <div class="p-4 border-t border-gray-100">
                            {{ $canjes->withQueryString()->links() }}
                        </div>
                    @endif
                </div>

            </div>
        </main>
    </div>

</body>
</html>
