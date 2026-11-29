<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial - FoodPass</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: "class" }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #E8F7D4; color: #121f05; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">
    @include('partials.sidebar')

    <main class="flex-1 ml-64 flex flex-col h-full relative">
        <div class="flex-1 overflow-y-auto p-8">
            <div class="max-w-6xl mx-auto space-y-8 pb-20">

                <!-- Estadísticas Superiores (Ancho completo) -->
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-black/5 w-full">
                    <h2 class="text-2xl font-bold mb-2">Tu Historial de Canjes</h2>
                    <p class="text-gray-500 text-sm mb-8">Resumen de los beneficios alimentarios redimidos.</p>

                    <div class="flex items-center">
                        <div class="flex-1">
                            <p class="text-xs text-gray-400 font-medium mb-1 uppercase tracking-wider">TOTAL CANJES</p>
                            <p class="text-4xl font-bold text-[#F97F2D]">{{ $canjes->total() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Filtros -->
                <div class="flex items-center justify-between">
                    <div class="flex gap-2">
                        <a href="{{ route('historial') }}"
                           class="px-5 py-2 rounded-full text-sm font-medium border transition-all {{ !request('filter') ? 'bg-black text-white' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50' }}">
                           Todos
                        </a>
                        <a href="{{ route('historial', ['filter' => 'ultimos_30']) }}"
                           class="px-5 py-2 rounded-full text-sm font-medium border transition-all {{ request('filter') == 'ultimos_30' ? 'bg-black text-white' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50' }}">
                           Últimos 30 días
                        </a>
                        <a href="{{ route('historial', ['filter' => 'pendientes']) }}"
                           class="px-5 py-2 rounded-full text-sm font-medium border transition-all {{ request('filter') == 'pendientes' ? 'bg-black text-white' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50' }}">
                           Pendientes
                        </a>
                    </div>
                </div>

                <!-- Tabla -->
                <div class="bg-white rounded-2xl shadow-sm border border-black/5 overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-lg font-bold">Historial de Canjes</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-xs text-gray-400 uppercase tracking-wider border-b border-gray-100 bg-gray-50/50">
                                    <th class="py-4 px-6 font-medium">CANJE</th>
                                    <th class="py-4 px-6 font-medium">SEDE</th>
                                    <th class="py-4 px-6 font-medium">FECHA Y HORA</th>
                                    <th class="py-4 px-6 font-medium">ESTADO</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-sm">
                                @forelse($canjes as $canje)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="py-4 px-6 font-medium text-gray-900">#FP-{{ str_pad($canje->id, 4, '0', STR_PAD_LEFT) }}</td>
                                    <td class="py-4 px-6 text-gray-700 font-semibold">
                                        <div class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-[18px] text-[#F97F2D]">storefront</span>
                                            {{ $canje->restaurante->nombre ?? 'Cafetería SENA' }}
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 text-gray-500">
                                        {{ $canje->creado_en ? \Carbon\Carbon::parse($canje->creado_en)->format('d/m/Y - H:i') : 'No disponible' }}
                                    </td>
                                    <td class="py-4 px-6">
                                        @if(in_array($canje->estado, ['exitoso', 'entregado']))
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">REDIMIDO</span>
                                        @elseif($canje->estado === 'pendiente')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">PENDIENTE</span>
                                        @elseif($canje->estado === 'expirado')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">EXPIRADO</span>
                                        @elseif($canje->estado === 'rechazado')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">RECHAZADO</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">{{ strtoupper($canje->estado) }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="py-10 text-center text-gray-400 italic">Aún no has realizado canjes.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="p-4 border-t border-gray-100 flex items-center justify-between text-sm text-gray-500">
                        <p>Mostrando {{ $canjes->firstItem() ?? 0 }} a {{ $canjes->lastItem() ?? 0 }} de {{ $canjes->total() }} canjes</p>
                        <div class="flex gap-2">
                            @if ($canjes->onFirstPage())
                                <span class="w-8 h-8 rounded-lg flex items-center justify-center bg-gray-50 text-gray-300 cursor-not-allowed">
                                    <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                                </span>
                            @else
                                <a href="{{ $canjes->previousPageUrl() }}" class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-gray-100 text-gray-700">
                                    <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                                </a>
                            @endif

                            @if ($canjes->hasMorePages())
                                <a href="{{ $canjes->nextPageUrl() }}" class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-gray-100 text-gray-700">
                                    <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                                </a>
                            @else
                                <span class="w-8 h-8 rounded-lg flex items-center justify-center bg-gray-50 text-gray-300 cursor-not-allowed">
                                    <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>
</body>
</html>