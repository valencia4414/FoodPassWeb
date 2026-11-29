<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguridad - FoodPass</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #E8F7D4; color: #333; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">
    @include('partials.sidebar')

    <main class="ml-64 flex-1 flex flex-col h-full overflow-y-auto bg-[#E8F7D4]">
        <div class="max-w-2xl mx-auto w-full pt-6 pb-24 px-4">
            
            <div class="flex items-center gap-3 mb-6 px-2">
                <a href="{{ route('perfil') }}" class="w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-600 hover:text-black">
                    <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                </a>
                <h1 class="text-[20px] font-bold text-gray-800">Seguridad</h1>
            </div>

            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest ml-2 mb-2">Acceso y Cuenta</p>
            
            <div class="bg-white rounded-2xl shadow-sm mb-6 overflow-hidden" x-data="{ pwd: {{ $errors->has('password') ? 'true' : 'false' }} }">
                
                <div class="border-b border-gray-100">
                    <button type="button" @click="pwd = !pwd" class="w-full flex items-center justify-between p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-[#EBF7D8] flex items-center justify-center text-[#9b4500]">
                                <span class="material-symbols-outlined text-[20px]">lock_reset</span>
                            </div>
                            <div class="text-left">
                                <p class="font-bold text-gray-800 text-sm">Cambiar Contraseña</p>
                                <p class="text-xs text-gray-500 mt-0.5">Protege tu cuenta con una clave fuerte</p>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-gray-400" x-text="pwd ? 'expand_less' : 'chevron_right'"></span>
                    </button>
                    
                    <div x-show="pwd" x-collapse class="px-4 pb-5 bg-gray-50 border-t border-gray-100">
                        @if(session('success_password'))
                            <div class="mt-4 p-3 bg-green-100 border border-green-300 text-green-800 text-xs font-bold rounded-lg flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                                {{ session('success_password') }}
                            </div>
                        @endif

                        @if($errors->has('password'))
                            <div class="mt-4 p-3 bg-red-100 border border-red-300 text-red-800 text-xs font-bold rounded-lg flex items-start gap-2">
                                <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
                                <ul class="list-disc pl-2">
                                    @foreach($errors->get('password') as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('perfil.password') }}" method="POST" class="space-y-3 pt-4">
                            @csrf 
                            @method('PUT')
                            <div>
                                <label class="text-[11px] font-bold text-gray-600 mb-1.5 block uppercase tracking-wider">Nueva Contraseña</label>
                                <input type="password" name="password" required placeholder="Ej: MiClave2026@" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:border-[#9b4500] focus:ring-1 focus:ring-[#9b4500] outline-none transition-all">
                                <p class="text-[10px] text-gray-500 mt-1.5">Debe tener mínimo 8 caracteres, una mayúscula, una minúscula, un número y un símbolo (ej: @, #, $).</p>
                            </div>
                            <button type="submit" class="w-full bg-[#9b4500] text-white font-bold text-xs py-3 rounded-xl hover:bg-[#7a3600] shadow-sm transition-all mt-2">
                                Actualizar Contraseña
                            </button>
                        </form>
                    </div>
                </div>

                <div class="flex items-center justify-between p-4 border-b border-gray-100" x-data="{ two: true }">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-[#EBF7D8] flex items-center justify-center text-[#9b4500]">
                            <span class="material-symbols-outlined text-[20px]">verified_user</span>
                        </div>
                        <p class="font-bold text-gray-800 text-sm">Verificación en dos pasos</p>
                    </div>
                    <button type="button" @click="two = !two" class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none" :class="two ? 'bg-[#F97F2D]' : 'bg-gray-200'">
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out" :class="two ? 'translate-x-5' : 'translate-x-0'"></span>
                    </button>
                </div>
            </div>

            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest ml-2 mb-2">Dispositivos y Sesiones</p>
            <div class="bg-white rounded-2xl shadow-sm mb-6 overflow-hidden">
                
                <!-- AQUÍ ESTABA EL ERROR, AHORA YA TIENE LA RUTA CORRECTA -->
                <a href="{{ route('perfil.sesiones') }}" class="flex items-center justify-between p-4 border-b border-gray-100 hover:bg-gray-50 cursor-pointer transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-[#EBF7D8] flex items-center justify-center text-[#9b4500]">
                            <span class="material-symbols-outlined text-[20px]">devices</span>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-sm">Sesiones Activas</p>
                            <p class="text-xs text-gray-500 mt-0.5">Revisa dónde está abierta tu cuenta</p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-gray-400">chevron_right</span>
                </a>

                <a href="{{ route('perfil.historial') }}" class="flex items-center justify-between p-4 hover:bg-gray-50 cursor-pointer transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-[#EBF7D8] flex items-center justify-center text-[#9b4500]">
                            <span class="material-symbols-outlined text-[20px]">history</span>
                        </div>
                        <p class="font-bold text-gray-800 text-sm">Historial de Inicios</p>
                    </div>
                    <span class="material-symbols-outlined text-gray-400">chevron_right</span>
                </a>
            </div>

            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest ml-2 mb-2">Privacidad</p>
            <div class="bg-white rounded-2xl shadow-sm mb-6 overflow-hidden">
                <form method="POST" action="{{ route('cuenta.destroy') }}" onsubmit="return confirm('¿Estás seguro de que deseas eliminar tu cuenta? Esta acción es irreversible.');" class="block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full flex items-center justify-between p-4 hover:bg-red-50 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-600">
                                <span class="material-symbols-outlined text-[20px]">delete</span>
                            </div>
                            <p class="font-bold text-red-600 text-sm">Eliminar mi cuenta</p>
                        </div>
                        <span class="material-symbols-outlined text-gray-400">chevron_right</span>
                    </button>
                </form>
            </div>

        </div>
    </main>
</body>
</html>