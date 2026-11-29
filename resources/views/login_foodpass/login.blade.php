<!DOCTYPE html>
<html class="light" lang="es">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>FoodPass - Iniciar Sesión</title>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script id="tailwind-config">
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        colors: {
          "fp-green-dark":  "#283E16",
          "fp-green-mid":   "#3a5a1c",
          "fp-green-light": "#E8F7D4",
          "fp-green-input": "#EBF7D8",
          "fp-orange":      "#F97F2D",
          "fp-orange-dark": "#e06d1f",
          "fp-text":        "#121f05",
          "fp-text-muted":  "#5a7a3a",
          "fp-border":      "#d5eac0",
        },
        fontFamily: {
          headline: ["Plus Jakarta Sans", "sans-serif"],
          body: ["Inter", "sans-serif"],
        }
      }
    }
  }
</script>
<style>
  .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
  body { font-family: 'Inter', sans-serif; background-color: #ffffff; color: #121f05; }
  h1, h2, h3, .font-headline { font-family: 'Plus Jakarta Sans', sans-serif; }
  [x-cloak] { display: none !important; }
</style>
</head>
<body class="bg-white min-h-screen flex items-center justify-center p-4 py-10 relative"
      x-data="{
          modalGoogle: {{ request('google_modal') ? 'true' : 'false' }},
          googlePaso: 1,
          googleEmail: '',
          googlePassword: '',
          googleNombre: '',
          mostrarPassword: false,
          errorEmail: '',
          cargandoGoogle: false,
          cuentaRecordada: null,
          init() {
              try {
                  const saved = localStorage.getItem('google_last_account');
                  if (saved) this.cuentaRecordada = JSON.parse(saved);
              } catch (e) {}
          },
          iniciarPasoEmail() {
              this.errorEmail = '';
              const email = this.googleEmail.trim();
              if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                  this.errorEmail = 'Introduce una dirección de correo válida';
                  return;
              }
              this.googlePaso = 2;
          },
          usarCuentaRecordada() {
              if (this.cuentaRecordada && this.cuentaRecordada.email) {
                  this.googleEmail = this.cuentaRecordada.email;
                  this.googleNombre = this.cuentaRecordada.name || '';
                  this.googlePaso = 2;
              }
          },
          olvidarCuentaRecordada() {
              localStorage.removeItem('google_last_account');
              this.cuentaRecordada = null;
              this.googleEmail = '';
              this.googlePaso = 1;
          },
          enviarGoogle() {
              this.cargandoGoogle = true;
              this.googlePaso = 3;
              try {
                  localStorage.setItem('google_last_account', JSON.stringify({
                      email: this.googleEmail.trim(),
                      name: this.googleNombre.trim() || this.googleEmail.split('@')[0]
                  }));
              } catch (e) {}
              setTimeout(() => {
                  document.getElementById('form-google-directo').submit();
              }, 1000);
          }
      }">

<!-- Decoración sutil verde pastel en las esquinas (estilo móvil limpio) -->
<div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
    <div class="absolute -top-32 -right-32 w-80 h-80 rounded-full bg-[#E8F7D4]/60 blur-3xl"></div>
    <div class="absolute -bottom-32 -left-32 w-80 h-80 rounded-full bg-[#F97F2D]/10 blur-3xl"></div>
</div>

<main class="w-full max-w-md relative z-10">
    <div class="bg-white rounded-[2rem] p-8 sm:p-10 shadow-[0_12px_40px_rgba(40,62,22,0.08)] border border-[#E8F7D4]">

        <!-- Logo FoodPass exactamente como en el móvil -->
        <div class="flex flex-col items-center mb-8">
            <div class="mb-1.5">
                <svg width="88" height="56" viewBox="0 0 80 52" fill="none" xmlns="http://www.w3.org/2000/svg">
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
            <h1 class="font-headline font-extrabold text-[28px] tracking-tight leading-none">
                <span class="text-[#F97F2D]">Food</span><span class="text-[#2F9B34]">Pass</span>
            </h1>
            <p class="text-[11px] font-bold text-[#283E16] tracking-wide mt-1">Gestión Alimentaria</p>
        </div>

        {{-- Errores --}}
        @if (isset($errors) && $errors->any())
        <div class="mb-5 px-4 py-3 bg-red-50 text-red-700 border border-red-200 rounded-xl text-sm font-semibold flex items-center gap-2.5">
            <span class="material-symbols-outlined text-lg shrink-0">error</span>
            <span>Correo o contraseña incorrectos.</span>
        </div>
        @endif

        <!-- Formulario -->
        <form action="{{ route('login.post') }}" method="POST" id="login-form" class="space-y-5">
            @csrf

            <!-- Correo -->
            <div>
                <label class="block text-[10px] font-bold text-[#283E16] uppercase tracking-wider mb-1.5 ml-1" for="email">
                    Dirección de correo electrónico
                </label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined text-[20px] text-[#5a7a3a] absolute left-3.5 pointer-events-none select-none">mail</span>
                    <input id="email" name="email" type="email" required
                           value="{{ old('email') }}"
                           placeholder="nombre@ejemplo.com"
                           style="padding-left: 2.75rem;"
                           class="w-full !pl-11 pr-4 py-3.5 bg-[#EBF7D8] border border-[#d5eac0] rounded-xl text-sm text-[#121f05] placeholder:text-[#7c9960] focus:border-[#F97F2D] focus:ring-2 focus:ring-[#F97F2D]/20 focus:bg-[#f4fbe9] outline-none transition-all"/>
                </div>
            </div>

            <!-- Contraseña -->
            <div>
                <div class="flex items-center justify-between mb-1.5 px-1">
                    <label class="block text-[10px] font-bold text-[#283E16] uppercase tracking-wider" for="password">
                        Contraseña
                    </label>
                    <a class="text-[11px] font-bold text-[#F97F2D] hover:underline" href="{{ route('password.request') }}">
                        ¿Olvidaste tu contraseña?
                    </a>
                </div>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined text-[20px] text-[#5a7a3a] absolute left-3.5 pointer-events-none select-none">lock</span>
                    <input id="password" name="password" type="password" required
                           placeholder="••••••••"
                           style="padding-left: 2.75rem; padding-right: 2.75rem;"
                           class="w-full !pl-11 !pr-11 py-3.5 bg-[#EBF7D8] border border-[#d5eac0] rounded-xl text-sm text-[#121f05] placeholder:text-[#7c9960] focus:border-[#F97F2D] focus:ring-2 focus:ring-[#F97F2D]/20 focus:bg-[#f4fbe9] outline-none transition-all"/>
                    <button type="button" onclick="togglePassword('password', this)"
                            class="absolute right-3.5 text-[#5a7a3a] hover:text-[#283E16] flex items-center justify-center focus:outline-none">
                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                    </button>
                </div>
            </div>

            <!-- Botón Entrar -->
            <button id="login-btn" type="submit"
                    class="w-full bg-[#F97F2D] hover:bg-[#e06d1f] active:scale-[0.98] text-white font-headline font-bold text-sm py-3.5 rounded-xl shadow-md shadow-[#F97F2D]/25 transition-all flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                <span id="btn-text">Entrar</span>
                <span id="btn-icon" class="material-symbols-outlined text-[18px]">arrow_forward</span>
                <svg id="btn-spinner" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </form>

        <!-- Divisor -->
        <div class="relative my-6">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-[#d5eac0]"></div>
            </div>
            <div class="relative flex justify-center text-[10px] uppercase tracking-widest font-bold">
                <span class="bg-white px-3 text-[#7c9960]">O continuar con</span>
            </div>
        </div>

        <!-- Botón Google -->
        <button @click="modalGoogle = true" type="button"
                class="w-full py-3 px-4 bg-[#EBF7D8] hover:bg-[#dff0c3] border border-[#d5eac0] rounded-xl text-sm font-semibold text-[#283E16] flex items-center justify-center gap-2.5 transition-colors cursor-pointer">
            <svg class="w-5 h-5 shrink-0" viewbox="0 0 24 24">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"></path>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"></path>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"></path>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"></path>
            </svg>
            <span>Continuar con Google</span>
        </button>

        <!-- Crear cuenta -->
        <p class="text-center mt-6 text-xs text-[#5a7a3a] font-medium">
            ¿No tienes una cuenta?
            <a class="text-[#F97F2D] font-bold hover:underline ml-1" href="{{ route('register') }}">Crear Cuenta</a>
        </p>
    </div>
</main>

<!-- MODAL GOOGLE -->
<div x-show="modalGoogle" x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4" x-transition>
    <div class="bg-white rounded-3xl max-w-md w-full p-8 shadow-2xl relative border border-gray-100 font-sans text-gray-800"
         @click.away="modalGoogle = false">

        <button type="button" @click="modalGoogle = false"
                class="absolute top-5 right-5 text-gray-400 hover:text-gray-600 rounded-full p-1.5 transition-colors">
            <span class="material-symbols-outlined text-xl">close</span>
        </button>

        <div class="text-center mb-6">
            <svg class="w-8 h-8 mx-auto mb-3" viewBox="0 0 24 24">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"></path>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"></path>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"></path>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"></path>
            </svg>
            <h3 class="text-2xl font-medium text-gray-900 tracking-tight" x-show="googlePaso === 1">Acceder</h3>
            <h3 class="text-2xl font-medium text-gray-900 tracking-tight" x-show="googlePaso === 2">Te damos la bienvenida</h3>
            <h3 class="text-2xl font-medium text-gray-900 tracking-tight" x-show="googlePaso === 3">Iniciando sesión...</h3>
            <p class="text-sm text-gray-600 mt-1">para continuar en <strong class="text-[#2F9B34] font-semibold">FoodPass SENA</strong></p>
        </div>

        <!-- Paso 1 -->
        <div x-show="googlePaso === 1" class="space-y-5">
            <template x-if="cuentaRecordada && cuentaRecordada.email">
                <div class="mb-4">
                    <p class="text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">Cuenta detectada:</p>
                    <div @click="usarCuentaRecordada()"
                         class="flex items-center justify-between p-3.5 rounded-2xl border border-gray-200 hover:border-[#F97F2D] hover:bg-orange-50/30 transition-all cursor-pointer group shadow-sm">
                        <div class="flex items-center gap-3 overflow-hidden">
                            <div class="w-10 h-10 rounded-full bg-[#F97F2D] text-white font-bold flex items-center justify-center text-sm shadow-sm shrink-0 uppercase"
                                 x-text="cuentaRecordada.email.charAt(0)"></div>
                            <div class="overflow-hidden text-left">
                                <p class="text-xs font-bold text-gray-900 truncate" x-text="cuentaRecordada.name || cuentaRecordada.email"></p>
                                <p class="text-[11px] text-gray-500 truncate" x-text="cuentaRecordada.email"></p>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-gray-400 group-hover:text-[#F97F2D]">arrow_forward</span>
                    </div>
                    <div class="flex justify-between items-center mt-2 px-1 text-xs">
                        <button type="button" @click="olvidarCuentaRecordada()" class="text-gray-400 hover:text-red-500 transition-colors">Quitar cuenta</button>
                        <button type="button" @click="cuentaRecordada = null; googleEmail = '';" class="text-[#F97F2D] hover:underline font-medium">Usar otra cuenta</button>
                    </div>
                </div>
            </template>
            <template x-if="!cuentaRecordada || !cuentaRecordada.email">
                <div class="space-y-4">
                    <div>
                        <input type="email" x-model="googleEmail" @keydown.enter.prevent="iniciarPasoEmail()"
                               placeholder="Correo electrónico"
                               class="w-full px-4 py-3.5 rounded-xl border border-gray-300 text-sm focus:border-[#F97F2D] focus:ring-2 focus:ring-orange-100 transition-all outline-none"
                               :class="errorEmail ? 'border-red-500 bg-red-50/20' : ''" autofocus>
                        <p x-show="errorEmail" x-text="errorEmail" class="text-xs text-red-600 mt-1.5 font-medium"></p>
                    </div>
                    <input type="text" x-model="googleNombre" @keydown.enter.prevent="iniciarPasoEmail()"
                           placeholder="Nombre completo (opcional)"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 text-xs text-gray-700 focus:border-[#F97F2D] focus:ring-1 focus:ring-orange-100 transition-all outline-none">
                    <div class="flex items-center justify-between pt-4">
                        <a href="{{ route('register') }}" class="text-sm font-medium text-[#F97F2D] hover:underline">Crear cuenta</a>
                        <button type="button" @click="iniciarPasoEmail()"
                                class="bg-[#F97F2D] hover:bg-[#e06d1f] text-white font-medium text-sm px-6 py-2.5 rounded-xl shadow transition-all cursor-pointer">
                            Siguiente
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <!-- Paso 2 -->
        <div x-show="googlePaso === 2" x-cloak class="space-y-5">
            <button type="button" @click="googlePaso = 1"
                    class="w-full flex items-center justify-center gap-2 py-1.5 px-3 rounded-full border border-gray-200 hover:bg-gray-50 text-xs text-gray-700 mx-auto transition-colors cursor-pointer max-w-xs">
                <span class="w-5 h-5 rounded-full bg-[#F97F2D] text-white flex items-center justify-center font-bold text-[10px] shrink-0 uppercase" x-text="googleEmail.charAt(0)"></span>
                <span class="truncate font-medium" x-text="googleEmail"></span>
                <span class="material-symbols-outlined text-sm text-gray-500">expand_more</span>
            </button>
            <div>
                <label class="block text-xs text-gray-600 mb-1.5 font-medium">Introduce tu contraseña de Google</label>
                <input :type="mostrarPassword ? 'text' : 'password'" x-model="googlePassword"
                       @keydown.enter.prevent="enviarGoogle()" placeholder="Contraseña"
                       class="w-full px-4 py-3.5 rounded-xl border border-gray-300 text-sm focus:border-[#F97F2D] focus:ring-2 focus:ring-orange-100 transition-all outline-none" autofocus>
                <div class="flex items-center gap-2 mt-2">
                    <input type="checkbox" id="show-pwd" x-model="mostrarPassword" class="rounded text-[#F97F2D] cursor-pointer">
                    <label for="show-pwd" class="text-xs text-gray-600 cursor-pointer select-none">Mostrar contraseña</label>
                </div>
            </div>
            <div class="flex items-center justify-between pt-4">
                <button type="button" @click="googlePaso = 1" class="text-sm font-medium text-[#F97F2D] hover:underline cursor-pointer">Atrás</button>
                <button type="button" @click="enviarGoogle()"
                        class="bg-[#F97F2D] hover:bg-[#e06d1f] text-white font-medium text-sm px-6 py-2.5 rounded-xl shadow transition-all cursor-pointer flex items-center gap-1.5">
                    <span>Siguiente</span>
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </button>
            </div>
        </div>

        <!-- Paso 3 -->
        <div x-show="googlePaso === 3" x-cloak class="py-8 text-center space-y-4">
            <div class="w-full bg-gray-100 h-1.5 rounded-full overflow-hidden relative">
                <div class="h-full bg-gradient-to-r from-[#4285F4] via-[#34A853] via-[#FBBC05] to-[#EA4335] animate-pulse w-full"></div>
            </div>
            <div class="w-12 h-12 rounded-full border-4 border-[#F97F2D] border-t-transparent animate-spin mx-auto mt-6"></div>
            <p class="text-sm font-semibold text-gray-800">Conectando con tu cuenta de Google...</p>
            <p class="text-xs text-gray-500" x-text="googleEmail"></p>
        </div>

        <form id="form-google-directo" action="{{ route('auth.google.vincular') }}" method="POST" class="hidden">
            @csrf
            <input type="hidden" name="email" :value="googleEmail">
            <input type="hidden" name="nombre" :value="googleNombre">
        </form>

        <div class="mt-6 pt-4 border-t border-gray-100">
            <a href="{{ route('auth.google') }}"
               class="w-full py-2 px-3 rounded-xl border border-gray-200 hover:bg-gray-50 text-[11px] font-medium text-gray-600 flex items-center justify-center gap-1.5 transition-colors">
                <span class="material-symbols-outlined text-sm text-gray-500">open_in_new</span>
                <span>Usar ventana emergente de Google OAuth</span>
            </a>
        </div>
    </div>
</div>

<script>
function togglePassword(fieldId, btn) {
    const input = document.getElementById(fieldId);
    const icon  = btn.querySelector('.material-symbols-outlined');
    if (!input || !icon) return;
    if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = 'visibility_off';
    } else {
        input.type = 'password';
        icon.textContent = 'visibility';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const form       = document.getElementById('login-form');
    const submitBtn  = document.getElementById('login-btn');
    const btnText    = document.getElementById('btn-text');
    const btnIcon    = document.getElementById('btn-icon');
    const btnSpinner = document.getElementById('btn-spinner');
    if (form && submitBtn) {
        form.addEventListener('submit', () => {
            submitBtn.setAttribute('disabled', 'disabled');
            if (btnText)    btnText.textContent = 'Iniciando sesión...';
            if (btnIcon)    btnIcon.classList.add('hidden');
            if (btnSpinner) btnSpinner.classList.remove('hidden');
        });
    }
});
</script>
</body></html>
