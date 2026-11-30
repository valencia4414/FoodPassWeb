<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodPass - Mi Perfil</title>
    <script>
        (function() {
            try {
                const theme = localStorage.getItem('fp_theme');
                if (theme === 'dark') document.documentElement.classList.add('dark');
                else document.documentElement.classList.remove('dark');
            } catch (e) {}
        })();
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>body { font-family: 'Inter', sans-serif; } [x-cloak] { display: none !important; }</style>
</head>
<body class="antialiased bg-[#E8F7D4] dark:bg-[#121f05] text-[#121f05] dark:text-[#E8F7D4] transition-colors duration-300 min-h-screen">
    @include('partials.sidebar')

    <main class="ml-64 min-h-screen p-6 md:p-8 transition-colors duration-300">
        <div class="max-w-5xl mx-auto">

            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-extrabold text-[#283E16] dark:text-white">Mi perfil</h1>
                <span class="text-xs font-bold text-[#5a7a3a] dark:text-emerald-300 bg-white/70 dark:bg-white/10 px-3 py-1.5 rounded-full border border-[#c8e6a0] dark:border-white/10">FoodPass v2.4</span>
            </div>

            <!-- HERO -->
            <div class="bg-[#283E16] rounded-3xl p-6 md:p-8 text-white shadow-xl mb-8 relative overflow-hidden">
                <div class="flex flex-col md:flex-row items-center md:items-start justify-between gap-6 relative z-10">
                    <div class="flex flex-col md:flex-row items-center gap-5 text-center md:text-left">
                        <div class="relative shrink-0">
                            <div class="w-24 h-24 rounded-full overflow-hidden shadow-lg border-4 border-[#F97F2D] bg-[#F97F2D]">
                                @if(auth()->user()->foto_perfil)
                                    <img id="avatar-preview" src="{{ asset('storage/' . auth()->user()->foto_perfil) }}" class="w-full h-full object-cover" alt="Avatar"/>
                                @else
                                    <img id="avatar-preview" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=F97F2D&color=fff&size=128" class="w-full h-full object-cover" alt="Avatar"/>
                                @endif
                            </div>
                        </div>
                        <div>
                            <h2 class="text-2xl font-extrabold text-white">{{ auth()->user()->name }}</h2>
                            <p class="text-[#F97F2D] text-sm font-medium mt-0.5">{{ auth()->user()->email }}</p>
                            <div class="mt-2.5 inline-flex items-center gap-2 bg-[#F97F2D]/20 border border-[#F97F2D]/40 text-[#ffb68e] px-3 py-1 rounded-full text-xs font-bold">
                                <span class="w-2 h-2 rounded-full bg-[#2F9B34]"></span>
                                <span>{{ auth()->user()->nombreRolVisible() }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4 md:gap-6 bg-white/5 border border-white/10 rounded-2xl px-6 py-4 w-full md:w-auto text-center">
                        <div>
                            <p class="text-2xl font-extrabold text-white">{{ auth()->user()->canjes()->count() }}</p>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-white/50 mt-0.5">Canjes</p>
                        </div>
                        <div class="border-x border-white/10 px-4">
                            <p class="text-lg font-extrabold text-[#4ade80]">{{ auth()->user()->activo ? 'Activo' : 'Inactivo' }}</p>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-white/50 mt-1">Estado</p>
                        </div>
                        <div>
                            <p class="text-lg font-extrabold text-[#F97F2D]">{{ auth()->user()->ficha ?: '—' }}</p>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-white/50 mt-1">Ficha</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-[#1b2711] rounded-2xl p-7 shadow-sm border border-gray-100 dark:border-white/10 transition-colors">
                        <h3 class="text-lg font-bold text-[#121f05] dark:text-white mb-6 flex items-center gap-2">
                            <span class="material-symbols-outlined text-[#F97F2D] text-xl">manage_accounts</span> Editar Información Personal
                        </h3>

                        @if(session('success'))
                        <div class="mb-5 px-4 py-3 bg-emerald-50 dark:bg-emerald-950/50 text-emerald-800 dark:text-emerald-200 border border-emerald-200 dark:border-emerald-700/40 rounded-xl text-sm font-semibold flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-lg shrink-0 text-emerald-600 dark:text-emerald-400">check_circle</span>
                            <span>{{ session('success') }}</span>
                        </div>
                        @endif

                        <form action="{{ route('perfil.update') }}" method="POST" id="form-perfil" enctype="multipart/form-data">
                            @csrf @method('PUT')
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="space-y-1">
                                    <label for="name" class="block text-[11px] font-bold uppercase tracking-widest text-[#574237] dark:text-emerald-200/90">Nombre Completo</label>
                                    <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}" class="w-full bg-gray-50 dark:bg-[#253418] border-gray-200 dark:border-white/15 text-gray-900 dark:text-white rounded-xl text-sm focus:ring-[#F97F2D] focus:border-[#F97F2D] transition-colors @error('name') border-red-500 @enderror">
                                    @error('name') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="space-y-1">
                                    <label for="email" class="block text-[11px] font-bold uppercase tracking-widest text-[#574237] dark:text-emerald-200/90">Correo Electrónico</label>
                                    <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}" class="w-full bg-gray-50 dark:bg-[#253418] border-gray-200 dark:border-white/15 text-gray-900 dark:text-white rounded-xl text-sm focus:ring-[#F97F2D] focus:border-[#F97F2D] transition-colors @error('email') border-red-500 @enderror">
                                    @error('email') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="space-y-1 md:col-span-2">
                                    <label for="ficha" class="block text-[11px] font-bold uppercase tracking-widest text-[#574237] dark:text-emerald-200/90">Ficha del Curso</label>
                                    <div class="relative">
                                        <span class="material-symbols-outlined text-[#F97F2D] text-[18px] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">school</span>
                                        <input type="text" name="ficha" id="ficha" inputmode="numeric" maxlength="10" placeholder="Ingresa tu número de ficha (ej. 3173467)" value="{{ old('ficha', auth()->user()->ficha) }}" class="w-full bg-gray-50 dark:bg-[#253418] border border-gray-200 dark:border-white/15 text-gray-900 dark:text-white rounded-xl text-sm font-bold pl-10 pr-3 py-2 focus:ring-[#F97F2D] focus:border-[#F97F2D] transition-colors @error('ficha') border-red-500 @enderror">
                                    </div>
                                    @error('ficha') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <div class="mt-8">
                                <button type="submit" class="w-full bg-[#F97F2D] hover:bg-[#e06d20] text-white font-bold text-sm py-3.5 rounded-xl flex items-center justify-center gap-2 shadow-lg shadow-[#F97F2D]/20 transition-all">Guardar Cambios</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="space-y-5">
                    <a href="{{ route('perfil.seguridad') }}" class="w-full bg-[#283E16] hover:bg-black text-white rounded-xl p-4 shadow-sm flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">security</span>
                        <span class="font-bold text-sm">Configuración de Seguridad</span>
                    </a>

                    <div class="bg-[#283E16] dark:bg-[#1b2711] rounded-2xl p-6 text-white shadow-md border border-transparent dark:border-white/10">
                        <span class="text-[10px] font-bold text-white/60 uppercase tracking-widest">FICHA DEL APRENDIZ</span>
                        <p class="text-3xl font-extrabold mt-1 text-[#F97F2D]">{{ auth()->user()->ficha ?: 'Sin asignar' }}</p>
                        <p class="text-xs text-white/70 mt-1 font-semibold">{{ auth()->user()->nombreRolVisible() }}</p>
                        <p class="text-[10px] text-white/50 mt-2 flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">badge</span> Doc: {{ auth()->user()->documento ?? 'No registrado' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>