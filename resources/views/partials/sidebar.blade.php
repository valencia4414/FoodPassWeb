<!-- SideNavBar Shell Reutilizable Oficial FoodPass -->
<style>
    [x-cloak] { display: none !important; }
</style>
<script>
    (function() {
        try {
            document.documentElement.classList.remove('dark');
            document.documentElement.classList.add('light');
            localStorage.removeItem('theme');
            localStorage.removeItem('fp_theme');
        } catch (e) {}
    })();
</script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<aside
    class="flex flex-col z-40 h-screen w-64 fixed left-0 top-0 overflow-y-auto bg-[#273517] shadow-2xl font-['Plus_Jakarta_Sans',sans-serif] tracking-wide shrink-0">
    <div class="px-4 pt-5 pb-6">
        <a href="{{ auth()->check() && auth()->user()->isAdmin() ? route('admin.platillos.index') : route('dashboard') }}"
           class="flex flex-col items-center justify-center rounded-2xl px-4 py-3.5 shadow-md transition-transform hover:scale-[1.01]"
           style="background-color: #ffffff;">
            <div class="mb-1">
                <svg width="64" height="42" viewBox="0 0 80 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 4H68C70.2091 4 72 5.79086 72 8V22C69.2386 22 67 24.2386 67 27" stroke="#F97F2D" stroke-width="2.5" stroke-linecap="round"/>
                    <path d="M8 22V8C8 5.79086 9.79086 4 12 4" stroke="#F97F2D" stroke-width="2.5" stroke-linecap="round"/>
                    <path d="M8 22C10.7614 22 13 24.2386 13 27" stroke="#F97F2D" stroke-width="2.5" stroke-linecap="round"/>
                    <path d="M13 27C13 29.7614 10.7614 32 8 32V44C8 46.2091 9.79086 48 12 48H68C70.2091 48 72 46.2091 72 44V32C69.2386 32 67 29.7614 67 27" stroke="#2F9B34" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="40" y1="11" x2="40" y2="15" stroke="#F97F2D" stroke-width="2" stroke-linecap="round"/>
                    <line x1="31" y1="13" x2="33" y2="16.5" stroke="#F97F2D" stroke-width="2" stroke-linecap="round"/>
                    <line x1="49" y1="13" x2="47" y2="16.5" stroke="#F97F2D" stroke-width="2" stroke-linecap="round"/>
                    <line x1="24" y1="19" x2="27.5" y2="21.5" stroke="#F97F2D" stroke-width="2" stroke-linecap="round"/>
                    <line x1="56" y1="19" x2="52.5" y2="21.5" stroke="#F97F2D" stroke-width="2" stroke-linecap="round"/>
                    <line x1="21" y1="27" x2="25" y2="27" stroke="#F97F2D" stroke-width="2" stroke-linecap="round"/>
                    <line x1="59" y1="27" x2="55" y2="27" stroke="#F97F2D" stroke-width="2" stroke-linecap="round"/>
                    <line x1="40" y1="31" x2="36" y2="19" stroke="#2F9B34" stroke-width="2" stroke-linecap="round"/>
                    <line x1="40" y1="31" x2="41.5" y2="18" stroke="#2F9B34" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="40" cy="31" r="1.5" fill="#2F9B34"/>
                </svg>
            </div>
            <h1 class="text-[22px] font-extrabold tracking-tight leading-none">
                <span style="color: #F97F2D;">Food</span><span style="color: #2F9B34;">Pass</span>
            </h1>
            <p class="text-[10px] font-bold tracking-wide mt-1" style="color: #283E16;">Gestión Alimentaria</p>
        </a>
    </div>

    <nav class="flex-1 px-4 space-y-2">
        @if(auth()->check() && auth()->user()->isAdmin())
            <!-- Vista Exclusiva del Rol Administrador (Solo Platillos del Día, sin QR ni otros módulos) -->
            <div class="pt-2 pb-1 px-4">
                <p class="text-[10px] font-bold tracking-widest uppercase text-white/40">Panel Administrador</p>
            </div>

            <a class="flex items-center gap-3 rounded-full px-4 py-3 mx-2 transition-all duration-200 {{ request()->routeIs('admin.platillos*') ? 'bg-[#F97F2D] text-white font-semibold shadow-lg shadow-[#F97F2D]/20 active:scale-95' : 'text-white/70 hover:text-white hover:bg-white/10 font-semibold' }}"
                href="{{ route('admin.platillos.index') }}">
                <span class="material-symbols-outlined" @if(request()->routeIs('admin.platillos*')) style="font-variation-settings: 'FILL' 1;" @endif>restaurant</span>
                <span class="text-sm">Platillos del Día</span>
            </a>
        @else
            <!-- 1. Inicio -->
            <a class="flex items-center gap-3 rounded-full px-4 py-3 mx-2 transition-all duration-200 {{ request()->routeIs('dashboard*') ? 'bg-[#F97F2D] text-white font-semibold shadow-lg shadow-[#F97F2D]/20 active:scale-95' : 'text-white/70 hover:text-white hover:bg-white/10 font-semibold' }}"
                href="{{ route('dashboard') }}">
                <span class="material-symbols-outlined" @if(request()->routeIs('dashboard*'))
                style="font-variation-settings: 'FILL' 1;" @endif>home</span>
                <span class="text-sm">Inicio</span>
            </a>

            <!-- 2. Menú -->
            <a class="flex items-center gap-3 rounded-full px-4 py-3 mx-2 transition-all duration-200 {{ request()->routeIs('menu-digital*') ? 'bg-[#F97F2D] text-white font-semibold shadow-lg shadow-[#F97F2D]/20 active:scale-95' : 'text-white/70 hover:text-white hover:bg-white/10 font-semibold' }}"
                href="{{ route('menu-digital') }}">
                <span class="material-symbols-outlined" @if(request()->routeIs('menu-digital*'))
                style="font-variation-settings: 'FILL' 1;" @endif>restaurant_menu</span>
                <span class="text-sm">Menú</span>
            </a>

            <!-- 3. Historial -->
            <a class="flex items-center gap-3 rounded-full px-4 py-3 mx-2 transition-all duration-200 {{ request()->routeIs('historial*') ? 'bg-[#F97F2D] text-white font-semibold shadow-lg shadow-[#F97F2D]/20 active:scale-95' : 'text-white/70 hover:text-white hover:bg-white/10 font-semibold' }}"
                href="{{ route('historial') }}">
                <span class="material-symbols-outlined" @if(request()->routeIs('historial*'))
                style="font-variation-settings: 'FILL' 1;" @endif>history</span>
                <span class="text-sm">Historial</span>
            </a>

            <!-- 4. Canje QR -->
            <a class="flex items-center gap-3 rounded-full px-4 py-3 mx-2 transition-all duration-200 {{ request()->routeIs('canje*') ? 'bg-[#F97F2D] text-white font-semibold shadow-lg shadow-[#F97F2D]/20 active:scale-95' : 'text-white/70 hover:text-white hover:bg-white/10 font-semibold' }}"
                href="{{ route('canje') }}">
                <span class="material-symbols-outlined" @if(request()->routeIs('canje*'))
                style="font-variation-settings: 'FILL' 1;" @endif>qr_code_scanner</span>
                <span class="text-sm">Canje QR</span>
            </a>

            <!-- 5. Perfil -->
            <a class="flex items-center gap-3 rounded-full px-4 py-3 mx-2 transition-all duration-200 {{ request()->routeIs('perfil*') ? 'bg-[#F97F2D] text-white font-semibold shadow-lg shadow-[#F97F2D]/20 active:scale-95' : 'text-white/70 hover:text-white hover:bg-white/10 font-semibold' }}"
                href="{{ route('perfil') }}">
                <span class="material-symbols-outlined" @if(request()->routeIs('perfil*'))
                style="font-variation-settings: 'FILL' 1;" @endif>person</span>
                <span class="text-sm">Perfil</span>
            </a>

            @if(auth()->check() && auth()->user()->isRestaurante())
                <div class="pt-4 pb-1 px-4">
                    <p class="text-[10px] font-bold tracking-widest uppercase text-white/40">Restaurante</p>
                </div>

                <a class="flex items-center gap-3 rounded-full px-4 py-3 mx-2 transition-all duration-200 {{ request()->routeIs('admin.platillos*') ? 'bg-[#F97F2D] text-white font-semibold shadow-lg shadow-[#F97F2D]/20 active:scale-95' : 'text-white/70 hover:text-white hover:bg-white/10 font-semibold' }}"
                    href="{{ route('admin.platillos.index') }}">
                    <span class="material-symbols-outlined" @if(request()->routeIs('admin.platillos*')) style="font-variation-settings: 'FILL' 1;" @endif>lunch_dining</span>
                    <span class="text-sm">Gestión Platillos</span>
                </a>
            @endif
        @endif
    </nav>

    <!-- Usuario autenticado al pie -->
    <div class="mt-auto p-6 border-t border-white/5 relative"
        x-data="{ openUserMenu: false, modalLogoutConfirm: false }">
        <!-- Botón del usuario -->
        <button @click="openUserMenu = !openUserMenu" @click.away="openUserMenu = false" type="button"
            class="w-full flex items-center justify-between gap-3 px-3 py-3 rounded-xl bg-white/5 hover:bg-white/10 transition-all text-left focus:outline-none group cursor-pointer">
            <div class="flex items-center gap-3 overflow-hidden">
                @if(auth()->check() && auth()->user()->foto_perfil)
                    <img alt="User avatar" class="w-10 h-10 rounded-full object-cover border border-white/20 shrink-0"
                        src="{{ asset('storage/' . auth()->user()->foto_perfil) }}" />
                @else
                    <div
                        class="w-10 h-10 rounded-full bg-[#F97F2D] text-white flex items-center justify-center font-bold text-sm shadow-sm shrink-0">
                        {{ auth()->check() ? substr(auth()->user()->name, 0, 1) : 'U' }}
                    </div>
                @endif
                <div class="overflow-hidden">
                    <p class="text-white font-bold truncate text-sm">
                        {{ auth()->check() ? auth()->user()->name : 'Usuario SENA' }}</p>
                    <p class="text-white/40 text-xs truncate">{{ auth()->check() ? auth()->user()->nombreRolVisible() : 'Aprendiz SENA' }}</p>
                </div>
            </div>
            <span
                class="material-symbols-outlined text-white/40 group-hover:text-white transition-colors text-[20px]">more_vert</span>
        </button>

        <!-- Menú desplegable: Única opción Cerrar sesión -->
        <div x-show="openUserMenu" x-transition x-cloak
            class="absolute bottom-20 left-6 right-6 bg-[#1b2610] rounded-2xl shadow-2xl border border-white/10 p-2 z-50">
            <button type="button" @click="modalLogoutConfirm = true; openUserMenu = false;"
                class="w-full flex items-center gap-3 px-4 py-3 text-sm font-bold text-red-400 hover:bg-red-500/20 hover:text-red-300 rounded-xl transition-colors text-left">
                <span class="material-symbols-outlined text-[20px]">logout</span>
                <span>Cerrar Sesión</span>
            </button>
        </div>

        <!-- Pop-up Modal de Confirmación para Cerrar Sesión -->
        <div x-show="modalLogoutConfirm" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm p-4"
            @click="modalLogoutConfirm = false" x-transition>
            <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl relative text-center" @click.stop>
                <div
                    class="w-14 h-14 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="material-symbols-outlined text-[30px]">logout</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">¿Cerrar Sesión?</h3>
                <p class="text-xs text-gray-500 mb-6">¿Estás seguro de que deseas salir de tu cuenta de FoodPass?</p>

                <form method="POST" action="{{ route('logout') }}" class="flex gap-3">
                    @csrf
                    <button type="button" @click="modalLogoutConfirm = false"
                        class="flex-1 border border-gray-300 text-gray-700 py-3 rounded-xl font-bold text-xs hover:bg-gray-50 transition-colors">
                        Cancelar
                    </button>
                    <button type="submit"
                        class="flex-1 bg-red-600 hover:bg-red-700 text-white py-3 rounded-xl font-bold text-xs shadow-md transition-colors">
                        Sí, Salir
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>
