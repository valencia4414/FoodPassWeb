<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodPass - Canje de Almuerzo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'fp-bg': '#E8F7D4',
                        'fp-dark': '#283E16',
                        'fp-orange': '#9b4500',
                        'fp-orange-hover': '#7a3600',
                        'fp-green-light': '#DCF0C2'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #E8F7D4; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <!-- Navbar Superior Limpio -->
    <header class="bg-white border-b border-gray-200 h-16 flex items-center px-6 shrink-0 z-10 shadow-sm">
        <div class="flex items-center gap-3">
            <!-- BOTÓN DE VOLVER -->
            <a href="{{ route('dashboard') }}" class="p-2 text-gray-500 hover:text-fp-dark transition-colors rounded-full hover:bg-gray-100 mr-2" title="Volver al inicio">
                <span class="material-symbols-outlined text-[24px]">arrow_back</span>
            </a>
            <!-- LOGO -->
            <div class="bg-fp-dark text-white p-1.5 rounded-lg">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
            </div>
            <div>
                <h1 class="font-bold text-gray-800 leading-tight">FoodPass</h1>
                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Canje de Almuerzo</p>
            </div>
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="flex-1 p-6 lg:p-10 flex justify-center">
        <div class="w-full max-w-5xl" x-data="{ tab: 'qr' }">
            
            @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-100 border border-red-300 text-red-800 text-sm font-semibold flex items-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined">error</span>
                    {{ session('error') }}
                </div>
            @endif
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-100 border border-green-300 text-green-800 text-sm font-semibold flex items-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined">check_circle</span>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Contenedor de Pestañas y Tarjeta Principal -->
            <div class="bg-white rounded-3xl shadow-[0_4px_20px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden mb-6">
                
                <!-- Pestañas -->
                <div class="p-4 bg-[#f4fbe9] border-b border-gray-100 flex justify-center">
                    <div class="bg-white p-1 rounded-full flex w-full max-w-2xl shadow-sm border border-gray-200">
                        <button @click="tab = 'qr'" 
                                class="flex-1 py-2.5 rounded-full text-sm font-bold flex items-center justify-center gap-2 transition-all"
                                :class="tab === 'qr' ? 'bg-[#f4fbe9] text-fp-dark border border-[#d5eac0]' : 'text-gray-500 hover:text-fp-dark'">
                            <span class="material-symbols-outlined text-[18px]">qr_code_scanner</span>
                            Código QR
                        </button>
                        <button @click="tab = 'manual'" 
                                class="flex-1 py-2.5 rounded-full text-sm font-bold flex items-center justify-center gap-2 transition-all"
                                :class="tab === 'manual' ? 'bg-[#f4fbe9] text-fp-dark border border-[#d5eac0]' : 'text-gray-500 hover:text-fp-dark'">
                            <span class="material-symbols-outlined text-[18px]">keyboard</span>
                            Código Manual
                        </button>
                    </div>
                </div>

                <!-- Área de Contenido -->
                <div class="p-10 flex flex-col items-center justify-center min-h-[320px] relative">
                    
                    <!-- Pestaña: Código QR -->
                    <div x-show="tab === 'qr'" x-cloak class="flex flex-col items-center w-full">
                        @if($ultimoQr)
                            <div class="text-center mb-6">
                                <h2 class="text-xl font-bold text-gray-800">Tu código QR de hoy</h2>
                                <p class="text-sm text-gray-500 mt-1">Presenta este código en la cafetería.</p>
                            </div>
                            <div class="bg-white p-4 rounded-2xl shadow-md border border-gray-100 mb-6">
                                {!! QrCode::size(220)->generate($ultimoQr) !!}
                            </div>
                            <form action="{{ route('canje.store') }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-fp-orange hover:bg-fp-orange-hover text-white font-bold py-3 px-8 rounded-xl shadow-md transition-all flex items-center gap-2 text-sm">
                                    <span class="material-symbols-outlined text-[20px]">sync</span>
                                    REGENERAR CÓDIGO QR
                                </button>
                            </form>
                        @else
                            <div class="w-24 h-24 bg-[#e8d5c8] rounded-2xl flex items-center justify-center mb-4 text-[#a06642]">
                                <span class="material-symbols-outlined text-[48px]">qr_code_2</span>
                            </div>
                            <h2 class="text-xl font-bold text-gray-800 mb-1">Sin código generado</h2>
                            <p class="text-sm text-gray-500 mb-6 text-center max-w-sm">Presiona el botón para generar tu código QR de hoy</p>
                            
                            <form action="{{ route('canje.store') }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-fp-orange hover:bg-fp-orange-hover text-white font-bold py-3 px-8 rounded-xl shadow-md transition-all flex items-center gap-2 text-sm">
                                    <span class="material-symbols-outlined text-[20px]">qr_code_scanner</span>
                                    GENERAR CÓDIGO QR
                                </button>
                            </form>
                        @endif
                    </div>

                    <!-- Pestaña: Código Manual -->
                    <div x-show="tab === 'manual'" x-cloak class="flex flex-col items-center w-full">
                        @if($ultimoQr)
                            @php
                                $codigoManual = 'FP-' . substr($ultimoQr, -4);
                                $partes = str_split($codigoManual);
                            @endphp
                            <h2 class="text-xl font-bold text-gray-800 mb-6">Tu código de hoy</h2>
                            
                            <div class="flex gap-2 mb-6">
                                @foreach($partes as $letra)
                                    @if($letra === '-')
                                        <div class="flex items-center justify-center text-2xl font-bold text-fp-dark px-1">-</div>
                                    @else
                                        <div class="w-12 h-14 bg-[#f4fbe9] border border-[#d5eac0] rounded-xl flex items-center justify-center text-2xl font-extrabold text-fp-dark shadow-sm">
                                            {{ $letra }}
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                            <p class="text-xs text-gray-500 mb-6 text-center max-w-sm">Dicta este código al cajero para que pueda validar tu almuerzo de hoy.</p>
                            
                            <form action="{{ route('canje.store') }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-fp-orange hover:bg-fp-orange-hover text-white font-bold py-3 px-8 rounded-xl shadow-md transition-all flex items-center gap-2 text-sm">
                                    <span class="material-symbols-outlined text-[20px]">sync</span>
                                    REGENERAR CÓDIGO MANUAL
                                </button>
                            </form>
                        @else
                            <h2 class="text-xl font-bold text-gray-800 mb-2">Tu código de hoy</h2>
                            <p class="text-sm text-gray-500 mb-6 text-center max-w-sm">Presiona el botón para generar tu código manual de hoy</p>
                            
                            <form action="{{ route('canje.store') }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-fp-orange hover:bg-fp-orange-hover text-white font-bold py-3 px-8 rounded-xl shadow-md transition-all flex items-center gap-2 text-sm">
                                    <span class="material-symbols-outlined text-[20px]">keyboard</span>
                                    GENERAR CÓDIGO
                                </button>
                            </form>
                        @endif
                    </div>

                </div>
            </div>

            <!-- Tarjetas Informativas -->
            <div class="bg-white rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-gray-100 p-2 flex flex-col">
                <div class="flex items-center gap-4 p-4 hover:bg-gray-50 rounded-xl transition-colors">
                    <div class="w-10 h-10 rounded-xl bg-[#f4fbe9] border border-[#d5eac0] flex items-center justify-center text-[#9b4500] shrink-0">
                        <span class="material-symbols-outlined text-[20px]">calendar_month</span>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Ciclo actual</p>
                        <p class="text-sm font-semibold text-gray-700">Noviembre 2026 — días hábiles</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 p-4 hover:bg-gray-50 rounded-xl transition-colors">
                    <div class="w-10 h-10 rounded-xl bg-[#f4fbe9] border border-[#d5eac0] flex items-center justify-center text-[#9b4500] shrink-0">
                        <span class="material-symbols-outlined text-[20px]">schedule</span>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Horario de canje</p>
                        <p class="text-sm font-semibold text-gray-700">9:00 AM – 3:30 PM (días hábiles)</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 p-4 hover:bg-gray-50 rounded-xl transition-colors">
                    <div class="w-10 h-10 rounded-xl bg-[#f4fbe9] border border-[#d5eac0] flex items-center justify-center text-[#9b4500] shrink-0">
                        <span class="material-symbols-outlined text-[20px]">timer</span>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Vigencia del QR</p>
                        <p class="text-sm font-semibold text-gray-700">El QR vence a las 3:30 PM (hora Colombia)</p>
                    </div>
                </div>
            </div>

        </div>
    </main>

</body>
</html>