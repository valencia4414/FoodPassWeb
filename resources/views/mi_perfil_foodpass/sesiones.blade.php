<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesiones Activas - FoodPass</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>body { font-family: 'Inter', sans-serif; background-color: #E8F7D4; color: #333; }</style>
</head>
<body class="flex h-screen overflow-hidden">
    @include('partials.sidebar')
    <main class="ml-64 flex-1 flex flex-col h-full overflow-y-auto bg-[#E8F7D4]">
        <div class="max-w-2xl mx-auto w-full pt-6 pb-24 px-4">
            <div class="flex items-center gap-3 mb-6 px-2">
                <a href="{{ route('perfil.seguridad') }}" class="w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-600 hover:text-black">
                    <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                </a>
                <h1 class="text-[20px] font-bold text-gray-800">Sesiones Activas</h1>
            </div>
            <div class="space-y-3">
                @forelse($sesiones as $sesion)
                    @php
                        $esActual = $sesion->id === session()->getId();
                        $ua = $sesion->user_agent ?? '';
                        $navegador = 'Navegador Desconocido';
                        if (str_contains($ua, 'Edg')) $navegador = 'Microsoft Edge';
                        elseif (str_contains($ua, 'Chrome')) $navegador = 'Google Chrome';
                        elseif (str_contains($ua, 'Firefox')) $navegador = 'Mozilla Firefox';
                        elseif (str_contains($ua, 'Safari')) $navegador = 'Safari';

                        $so = 'Dispositivo';
                        if (str_contains($ua, 'Windows')) $so = 'Windows';
                        elseif (str_contains($ua, 'Android')) $so = 'Android';
                        elseif (str_contains($ua, 'iPhone') || str_contains($ua, 'iPad')) $so = 'iOS';
                        elseif (str_contains($ua, 'Mac OS')) $so = 'macOS';
                        elseif (str_contains($ua, 'Linux')) $so = 'Linux';

                        $ip = $sesion->ip_address ?? 'Desconocida';
                        $lugar = in_array($ip, ['127.0.0.1', '::1']) ? 'Equipo local (Localhost)' : 'Red / IP: ' . $ip;
                    @endphp
                    <div class="bg-white rounded-2xl p-4 shadow-sm flex items-center justify-between {{ $esActual ? 'border-2 border-[#F97F2D]' : '' }}">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full {{ $esActual ? 'bg-[#F97F2D] text-white' : 'bg-gray-100 text-gray-500' }} flex items-center justify-center">
                                <span class="material-symbols-outlined text-[24px]">{{ $esActual ? 'computer' : 'devices' }}</span>
                            </div>
                            <div>
                                <p class="font-bold text-gray-800 text-sm">
                                    {{ $navegador }} · {{ $so }}
                                    @if($esActual)<span class="text-[10px] bg-[#F97F2D] text-white px-2 py-0.5 rounded-full ml-1">ESTE DISPOSITIVO</span>@endif
                                </p>
                                <p class="text-xs text-gray-500 mt-0.5">Lugar: {{ $lugar }} · IP: {{ $ip }}</p>
                                <p class="text-[10px] text-gray-400 mt-1">Última actividad: {{ \Carbon\Carbon::createFromTimestamp($sesion->last_activity)->diffForHumans() }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl p-8 text-center text-gray-500 shadow-sm">No hay sesiones registradas.</div>
                @endforelse
            </div>
        </div>
    </main>
</body>
</html>