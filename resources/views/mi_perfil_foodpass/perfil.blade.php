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
                if (theme === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        fp: {
                            dark: '#283E16',
                            light: '#E8F7D4',
                            orange: '#F97F2D',
                            orangeHover: '#e06d20'
                        }
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="antialiased bg-[#E8F7D4] dark:bg-[#121f05] text-[#121f05] dark:text-[#E8F7D4] transition-colors duration-300 min-h-screen">
    @include('partials.sidebar')

    <main class="ml-64 min-h-screen p-6 md:p-8 transition-colors duration-300">
        <div class="max-w-5xl mx-auto">

            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-extrabold text-[#283E16] dark:text-white">Mi perfil</h1>
                <span class="text-xs font-bold text-[#5a7a3a] dark:text-emerald-300 bg-white/70 dark:bg-white/10 px-3 py-1.5 rounded-full border border-[#c8e6a0] dark:border-white/10">
                    FoodPass v2.4
                </span>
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
                            <button type="button" onclick="document.getElementById('foto_perfil').click()" title="Cambiar foto"
                                    class="absolute bottom-0 right-0 w-8 h-8 bg-[#2F9B34] hover:bg-[#258029] rounded-full flex items-center justify-center text-white shadow-md border-2 border-[#283E16] transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-[15px]">photo_camera</span>
                            </button>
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

                    <!-- 3 Contadores: CANJES | ESTADO | FICHA -->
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

                <!-- FORMULARIO -->
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-[#1b2711] rounded-2xl p-7 shadow-sm border border-gray-100 dark:border-white/10 transition-colors">
                        <h3 class="text-lg font-bold text-[#121f05] dark:text-white mb-6 flex items-center gap-2">
                            <span class="material-symbols-outlined text-[#F97F2D] text-xl">manage_accounts</span>
                            <span>Editar Información Personal</span>
                        </h3>

                        <form action="{{ route('perfil.update') }}" method="POST" id="form-perfil" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <input type="file" name="foto_perfil" id="foto_perfil" class="hidden" accept="image/*" onchange="previewImage(event)">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="space-y-1">
                                    <label for="name" class="block text-[11px] font-bold uppercase tracking-widest text-[#574237] dark:text-emerald-200/90">Nombre Completo</label>
                                    <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}" placeholder="Ej: Juan Pérez"
                                           class="w-full bg-gray-50 dark:bg-[#253418] border-gray-200 dark:border-white/15 text-gray-900 dark:text-white rounded-xl text-sm focus:ring-[#F97F2D] focus:border-[#F97F2D] transition-colors @error('name') border-red-500 @enderror">
                                    <p id="error-name" class="text-red-500 text-[10px] mt-1 hidden">El nombre no puede estar vacío.</p>
                                    @error('name') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div class="space-y-1">
                                    <label for="email" class="block text-[11px] font-bold uppercase tracking-widest text-[#574237] dark:text-emerald-200/90">Correo Electrónico</label>
                                    <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}" placeholder="usuario@foodpass.com"
                                           class="w-full bg-gray-50 dark:bg-[#253418] border-gray-200 dark:border-white/15 text-gray-900 dark:text-white rounded-xl text-sm focus:ring-[#F97F2D] focus:border-[#F97F2D] transition-colors @error('email') border-red-500 @enderror">
                                    <p id="error-email" class="text-red-500 text-[10px] mt-1 hidden">Ingresa un correo válido.</p>
                                    @error('email') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                                </div>

                                <!-- Ficha (solo lectura) -->
                                <div class="space-y-1 md:col-span-2">
                                    <label class="block text-[11px] font-bold uppercase tracking-widest text-[#574237] dark:text-emerald-200/90">Ficha del Curso</label>
                                    <div class="w-full bg-[#EBF7D8] dark:bg-[#253418] border border-[#d5eac0] dark:border-white/15 text-[#283E16] dark:text-white rounded-xl text-sm font-bold px-3 py-2 flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[#F97F2D] text-[18px]">school</span>
                                        <span>{{ auth()->user()->ficha ?: 'No registrada' }}</span>
                                    </div>
                                    <p class="text-[10px] text-gray-400 mt-1">La ficha solo puede ser modificada por coordinación.</p>
                                </div>
                            </div>

                            <div class="mt-8">
                                <button type="submit" id="btn-save" class="w-full bg-[#F97F2D] hover:bg-[#e06d20] text-white font-bold text-sm py-3.5 rounded-xl flex items-center justify-center gap-2 shadow-lg shadow-[#F97F2D]/20 transition-all cursor-pointer">
                                    <span id="btn-text">Guardar Cambios</span>
                                    <div id="btn-spinner" class="hidden w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- COLUMNA DERECHA -->
                <div class="space-y-5">

                    <!-- Botón Configuración de Seguridad -->
                    <a href="{{ route('perfil.seguridad') }}" class="w-full bg-[#283E16] hover:bg-black text-white rounded-xl p-4 shadow-sm flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">security</span>
                        <span class="font-bold text-sm">Configuración de Seguridad</span>
                    </a>

                    <!-- Modo oscuro -->
                    <div class="bg-white dark:bg-[#1b2711] rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-white/10 transition-colors"
                         x-data="{
                            isDark: document.documentElement.classList.contains('dark'),
                            toggleTheme() {
                                this.isDark = !this.isDark;
                                if (this.isDark) {
                                    document.documentElement.classList.add('dark');
                                    document.documentElement.classList.remove('light');
                                    localStorage.setItem('fp_theme', 'dark');
                                } else {
                                    document.documentElement.classList.remove('dark');
                                    document.documentElement.classList.add('light');
                                    localStorage.setItem('fp_theme', 'light');
                                }
                                window.dispatchEvent(new CustomEvent('theme-changed', { detail: { dark: this.isDark } }));
                            }
                         }"
                         @theme-changed.window="isDark = $event.detail.dark">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-[10px] font-bold text-[#574237] dark:text-emerald-300 uppercase tracking-widest block">APARIENCIA DEL SISTEMA</span>
                            <span class="material-symbols-outlined text-lg text-amber-500" x-show="!isDark">light_mode</span>
                            <span class="material-symbols-outlined text-lg text-amber-300" x-show="isDark" x-cloak>dark_mode</span>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <h4 class="text-sm font-bold text-[#121f05] dark:text-white" x-text="isDark ? 'Modo Oscuro Activo' : 'Modo Claro Activo'"></h4>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Alterna el tema visual de la aplicación.</p>
                            </div>
                            <button type="button" @click="toggleTheme()"
                                    class="relative inline-flex h-7 w-14 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                                    :class="isDark ? 'bg-[#F97F2D]' : 'bg-gray-300 dark:bg-gray-700'"
                                    title="Alternar Modo Oscuro / Claro">
                                <span class="sr-only">Cambiar modo oscuro</span>
                                <span aria-hidden="true"
                                      class="pointer-events-none inline-flex items-center justify-center h-6 w-6 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                                      :class="isDark ? 'translate-x-7' : 'translate-x-0'">
                                    <span class="material-symbols-outlined text-[14px]" :class="isDark ? 'text-[#F97F2D]' : 'text-amber-500'" x-text="isDark ? 'dark_mode' : 'light_mode'"></span>
                                </span>
                            </button>
                        </div>

                        <div class="grid grid-cols-2 gap-2 mt-4 pt-3 border-t border-gray-100 dark:border-white/10">
                            <button type="button" @click="if (isDark) toggleTheme()"
                                    class="flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl text-xs font-bold transition-all border cursor-pointer"
                                    :class="!isDark ? 'bg-amber-50 text-amber-900 border-amber-300 shadow-sm' : 'bg-gray-50 dark:bg-white/5 text-gray-600 dark:text-gray-400 border-transparent hover:bg-gray-100 dark:hover:bg-white/10'">
                                <span class="material-symbols-outlined text-[16px]">wb_sunny</span>
                                <span>Claro</span>
                            </button>
                            <button type="button" @click="if (!isDark) toggleTheme()"
                                    class="flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl text-xs font-bold transition-all border cursor-pointer"
                                    :class="isDark ? 'bg-[#283E16] text-white border-[#F97F2D] shadow-sm' : 'bg-gray-50 dark:bg-white/5 text-gray-600 dark:text-gray-400 border-transparent hover:bg-gray-100 dark:hover:bg-white/10'">
                                <span class="material-symbols-outlined text-[16px]">dark_mode</span>
                                <span>Oscuro</span>
                            </button>
                        </div>
                    </div>

                    <!-- Ficha del Aprendiz -->
                    <div class="bg-[#283E16] dark:bg-[#1b2711] rounded-2xl p-6 text-white shadow-md border border-transparent dark:border-white/10">
                        <span class="text-[10px] font-bold text-white/60 uppercase tracking-widest">FICHA DEL APRENDIZ</span>
                        <p class="text-3xl font-extrabold mt-1 text-[#F97F2D]">{{ auth()->user()->ficha ?: 'Sin asignar' }}</p>
                        <p class="text-xs text-white/70 mt-1 font-semibold">{{ auth()->user()->nombreRolVisible() }}</p>
                        <p class="text-[10px] text-white/50 mt-2 flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">badge</span>
                            Doc: {{ auth()->user()->documento ?? 'No registrado' }}
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <script>
        function previewImage(event) {
            const input = event.target;
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('avatar-preview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        document.getElementById('form-perfil').addEventListener('submit', function(e) {
            let hasErrors = false;
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const errorName = document.getElementById('error-name');
            const errorEmail = document.getElementById('error-email');

            nameInput.classList.remove('border-red-500');
            emailInput.classList.remove('border-red-500');
            errorName.classList.add('hidden');
            errorEmail.classList.add('hidden');

            if(nameInput.value.trim() === '') {
                nameInput.classList.add('border-red-500');
                errorName.classList.remove('hidden');
                hasErrors = true;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if(!emailRegex.test(emailInput.value.trim())) {
                emailInput.classList.add('border-red-500');
                errorEmail.classList.remove('hidden');
                hasErrors = true;
            }

            if(hasErrors) {
                e.preventDefault();
                return;
            }

            const btn = document.getElementById('btn-save');
            const text = document.getElementById('btn-text');
            const spinner = document.getElementById('btn-spinner');

            btn.disabled = true;
            btn.classList.add('opacity-70', 'cursor-not-allowed');
            text.innerText = 'Procesando...';
            spinner.classList.remove('hidden');
        });
    </script>
</body>
</html>