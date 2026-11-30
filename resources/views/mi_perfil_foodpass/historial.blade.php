<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Inicios - FoodPass</title>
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
                <h1 class="text-[20px] font-bold text-gray-800">Historial de Inicios</h1>
            </div>
            <div class="space-y-3">
                @forelse($historial as $hito)
                    <div class="bg-white rounded-2xl p-4 shadow-sm flex items-center justify-between">
                        @php
                            $ua = $hito->user_agent ?? '';
                            $navegador = 'Navegador desconocido';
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
                        @endphp
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-[#EBF7D8] flex items-center justify-center text-[#9b4500]">
                                <span class="material-symbols-outlined text-[20px]">login</span>
                            </div>
                            <div>
                                <p class="font-bold text-gray-800 text-sm">Inicio de sesión exitoso</p>
                                <p class="text-xs text-gray-600 mt-0.5 font-medium">Dispositivo: {{ $navegador }} en {{ $so }}</p>
                                <p class="text-[11px] text-gray-400 mt-0.5">IP: {{ $hito->ip_address ?? 'Desconocida' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-bold text-gray-700">{{ $hito->login_at->format('d/m/Y') }}</p>
                            <p class="text-[10px] text-gray-500">{{ $hito->login_at->format('h:i A') }}</p>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl p-8 text-center text-gray-500 shadow-sm">Aún no hay registros de inicio de sesión.</div>
                @endforelse
            </div>
            <div class="mt-6">{{ $historial->links() }}</div>
        </div>
    </main>
</body>
</html>