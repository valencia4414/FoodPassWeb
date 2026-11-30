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

<div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
    <div class="absolute -top-32 -right-32 w-80 h-80 rounded-full bg-[#E8F7D4]/60 blur-3xl"></div>
    <div class="absolute -bottom-32 -left-32 w-80 h-80 rounded-full bg-[#F97F2D]/10 blur-3xl"></div>
</div>

<main class="w-full max-w-md relative z-10">
    <div class="bg-white rounded-[2rem] p-8 sm:p-10 shadow-[0_12px_40px_rgba(40,62,22,0.08)] border border-[#E8F7D4]">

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

        @if (isset($errors) && $errors->any())
        <div class="mb-5 px-4 py-3 bg-red-50 text-red-700 border border-red-200 rounded-xl text-sm font-semibold flex items-center gap-2.5">
            <span class="material-symbols-outlined text-lg shrink-0">error</span>
            <span>{{ $errors->first() }}</span>
        </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" id="login-form" class="space-y-5">
            @csrf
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

            <button id="login-btn" type="submit"
                    class="w-full bg-[#F97F2D] hover:bg-[#e06d1f] active:scale-[0.98] text-white font-headline font-bold text-sm py-3.5 rounded-xl shadow-md shadow-[#F97F2D]/25 transition-all flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                <span id="btn-text">Entrar</span>
                <span id="btn-icon" class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </button>
        </form>

        <p class="text-center mt-6 text-xs text-[#5a7a3a] font-medium">
            ¿No tienes una cuenta?
            <a class="text-[#F97F2D] font-bold hover:underline ml-1" href="{{ route('register') }}">Crear Cuenta</a>
        </p>
    </div>
</main>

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
</script>
</body></html>