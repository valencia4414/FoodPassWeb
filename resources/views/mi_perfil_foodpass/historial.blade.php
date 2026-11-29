
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Inicios - FoodPass</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #E8F7D4;
            color: #333;
        }
    </style>
</head>

<body class="min-h-screen bg-[#E8F7D4]">

    @include('partials.sidebar')

    <main class="ml-64 min-h-screen overflow-y-auto bg-[#E8F7D4]">

        <div class="max-w-3xl mx-auto w-full pt-8 pb-24 px-6">

            <!-- Encabezado -->
            <div class="flex items-center gap-4 mb-8">

                <a href="{{ route('perfil.seguridad') }}"
                   class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-600 hover:text-black hover:bg-gray-100 transition">

                    <span class="material-symbols-outlined">
                        arrow_back
                    </span>

                </a>

                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Historial de Inicios
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Consulta los accesos recientes a tu cuenta.
                    </p>
                </div>

            </div>

            <!-- Información -->
            <div class="bg-white rounded-2xl p-5 shadow-sm mb-6 border border-[#D6E9BD]">

                <div class="flex items-center gap-3">

                    <div class="w-12 h-12 rounded-full bg-[#EBF7D8] flex items-center justify-center text-[#7A9B43]">

                        <span class="material-symbols-outlined text-2xl">
                            security
                        </span>

                    </div>

                    <div>
                        <h2 class="font-bold text-gray-800">
                            Seguridad de tu cuenta
                        </h2>

                        <p class="text-sm text-gray-500">
                            Aquí puedes revisar cuándo se ha iniciado sesión.
                        </p>
                    </div>

                </div>

            </div>

            <!-- Historial -->
            <div class="space-y-4">

                @forelse($historial as $hito)

                    <div class="bg-white rounded-2xl p-5 shadow-sm border border-[#E5EED9]">

                        <div class="flex items-center justify-between gap-4">

                            <!-- Información del acceso -->
                            <div class="flex items-center gap-4">

                                <div class="w-12 h-12 shrink-0 rounded-full bg-[#EBF7D8] flex items-center justify-center text-[#7A9B43]">

                                    <span class="material-symbols-outlined text-xl">
                                        login
                                    </span>

                                </div>

                                <div>

                                    <p class="font-bold text-gray-800 text-sm">
                                        Inicio de sesión exitoso
                                    </p>

                                    <p class="text-xs text-gray-500 mt-1">
                                        IP:
                                        {{ $hito->ip_address ?? 'Desconocida' }}
                                    </p>

                                </div>

                            </div>

                            <!-- Fecha -->
                            <div class="text-right shrink-0">

                                @if($hito->login_at)

                                    <p class="text-sm font-bold text-gray-700">
                                        {{ \Carbon\Carbon::parse($hito->login_at)->format('d/m/Y') }}
                                    </p>

                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ \Carbon\Carbon::parse($hito->login_at)->format('h:i A') }}
                                    </p>

                                @else

                                    <p class="text-xs text-gray-400">
                                        Fecha no disponible
                                    </p>

                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    <!-- Estado vacío -->
                    <div class="bg-white rounded-2xl p-10 text-center shadow-sm border border-[#E5EED9]">

                        <div class="w-16 h-16 mx-auto rounded-full bg-[#EBF7D8] flex items-center justify-center mb-4">

                            <span class="material-symbols-outlined text-3xl text-[#7A9B43]">
                                history
                            </span>

                        </div>

                        <h3 class="font-bold text-gray-800 mb-2">
                            No hay registros todavía
                        </h3>

                        <p class="text-sm text-gray-500">
                            Aún no hay registros de inicio de sesión asociados a tu cuenta.
                        </p>

                    </div>

                @endforelse

            </div>

            <!-- Paginación -->
            @if($historial->hasPages())

                <div class="mt-8 bg-white rounded-xl p-4 shadow-sm">

                    {{ $historial->links() }}

                </div>

            @endif

        </div>

    </main>

</body>
</html>
