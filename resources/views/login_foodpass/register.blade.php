<!DOCTYPE html>
<html class="light" lang="es"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>FoodPass - Crear cuenta</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-tertiary-fixed": "#002203",
                    "on-tertiary": "#ffffff",
                    "surface-container-high": "#dcefc3",
                    "surface": "#E8F7D4",
                    "surface-container-low": "#EBF7D8",
                    "on-primary-container": "#5f2700",
                    "primary": "#9b4500",
                    "on-primary": "#ffffff",
                    "surface-container": "#DCF0C2",
                    "primary-fixed": "#ffdbc9",
                    "background": "#E8F7D4",
                    "on-secondary-container": "#682800",
                    "on-background": "#121f05",
                    "tertiary-fixed-dim": "#73dd6d",
                    "tertiary": "#006e16",
                    "error": "#ba1a1a",
                    "on-secondary-fixed": "#341000",
                    "error-container": "#ffdad6",
                    "secondary-fixed": "#ffdbcb",
                    "primary-fixed-dim": "#ffb68e",
                    "primary-container": "#f97f2d",
                    "tertiary-fixed": "#8ffb86",
                    "on-error-container": "#93000a",
                    "inverse-on-surface": "#e5f7cb",
                    "surface-container-highest": "#d7e9bd",
                    "inverse-surface": "#283E16",
                    "surface-dim": "#cee0b5",
                    "secondary-fixed-dim": "#ffb693",
                    "on-secondary": "#ffffff",
                    "outline": "#8b7265",
                    "on-secondary-fixed-variant": "#7a3000",
                    "surface-container-lowest": "#ffffff",
                    "on-tertiary-fixed-variant": "#00530e",
                    "on-error": "#ffffff",
                    "on-primary-fixed-variant": "#763300",
                    "inverse-primary": "#ffb68e",
                    "surface-bright": "#E8F7D4",
                    "secondary-container": "#fd8544",
                    "surface-tint": "#9b4500",
                    "on-surface-variant": "#574237",
                    "tertiary-container": "#4cb64b",
                    "outline-variant": "#dec1b2",
                    "secondary": "#a04100",
                    "surface-variant": "#d7e9bd",
                    "on-surface": "#121f05",
                    "on-tertiary-container": "#004209",
                    "on-primary-fixed": "#331200"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "fontFamily": {
                    "headline": ["Plus Jakarta Sans"],
                    "body": ["Inter"],
                    "label": ["Inter"]
            }
          },
        },
      }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            font-family: 'Inter', sans-serif;
        }
        h1, h2, h3, .font-headline {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-white text-[#121f05] min-h-screen flex items-center justify-center p-4 py-10 relative overflow-y-auto">
<!-- Background Decoration -->
<div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
<div class="absolute -top-32 -right-32 w-80 h-80 bg-[#E8F7D4]/60 rounded-full blur-3xl"></div>
<div class="absolute -bottom-32 -left-32 w-80 h-80 bg-[#F97F2D]/10 rounded-full blur-3xl"></div>
</div>
<!-- Main Content Container -->
<main class="w-full max-w-md relative z-10">
<!-- Register Card -->
<div class="bg-white rounded-[2rem] p-8 sm:p-10 shadow-[0_12px_40px_rgba(40,62,22,0.08)] border border-[#E8F7D4]">
<!-- Logo Section -->
<div class="flex flex-col items-center mb-7">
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
    <h1 class="font-headline font-extrabold text-[26px] tracking-tight leading-none">
        <span class="text-[#F97F2D]">Food</span><span class="text-[#2F9B34]">Pass</span>
    </h1>
    <p class="text-[11px] font-bold text-[#283E16] tracking-wide mt-1">Gestión Alimentaria • Registro</p>
</div>
<!-- Register Form -->
<form action="{{ route('register.post') }}" method="POST" class="space-y-5" id="register-form" novalidate>
@csrf

{{-- Errores generales; el rechazo del padrón se muestra en un modal --}}
@if ($errors->any() && !session('rechazo_beneficiario'))
<div class="px-4 py-3 bg-error-container text-on-error-container rounded-xl text-sm font-semibold flex items-center gap-2">
    <span class="material-symbols-outlined text-base">warning</span>
    <span>{{ $errors->first() }}</span>
</div>
@endif

<!-- Cédula Field -->
<div class="space-y-1.5">
<label class="block font-bold text-[#283E16] ml-1 uppercase tracking-wider text-[10px]" for="cedula">Cédula de ciudadanía</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined text-[20px] text-[#5a7a3a] absolute left-3.5 pointer-events-none">badge</span>
<input style="padding-left: 2.75rem;" class="w-full !pl-11 pr-4 py-3.5 bg-[#EBF7D8] border border-[#d5eac0] rounded-xl focus:border-[#F97F2D] focus:ring-2 focus:ring-[#F97F2D]/20 transition-all outline-none text-sm text-[#121f05] placeholder:text-[#7c9960]"
       id="cedula" name="cedula" placeholder="Ej: 1144098312" value="{{ old('cedula') }}" inputmode="numeric" required type="text"/>
</div>
<p id="cedula-error" class="hidden text-xs text-error font-medium ml-1 mt-1 flex items-center gap-1">
  <span class="material-symbols-outlined text-[16px]">error</span>
  <span class="error-msg"></span>
</p>
<p class="text-[11px] text-[#5a7a3a] ml-1">Verificamos tu cédula en el padrón oficial de beneficiarios SENA.</p>
</div>

<!-- Ficha del Curso Field -->
<div class="space-y-1.5">
<label class="block font-bold text-[#283E16] ml-1 uppercase tracking-wider text-[10px]" for="ficha">Ficha del curso</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined text-[20px] text-[#5a7a3a] absolute left-3.5 pointer-events-none">school</span>
<input style="padding-left: 2.75rem;" class="w-full !pl-11 pr-4 py-3.5 bg-[#EBF7D8] border border-[#d5eac0] rounded-xl focus:border-[#F97F2D] focus:ring-2 focus:ring-[#F97F2D]/20 transition-all outline-none text-sm text-[#121f05] placeholder:text-[#7c9960]"
       id="ficha" name="ficha" placeholder="Ej: 3177645" value="{{ old('ficha') }}" inputmode="numeric" required type="text"/>
</div>
<p id="ficha-error" class="hidden text-xs text-error font-medium ml-1 mt-1 flex items-center gap-1">
  <span class="material-symbols-outlined text-[16px]">error</span>
  <span class="error-msg"></span>
</p>
<p class="text-[11px] text-[#5a7a3a] ml-1">La ficha con la que estás matriculado en el SENA.</p>
</div>

<!-- Name Field -->
<div class="space-y-1.5">
<label class="block font-bold text-[#283E16] ml-1 uppercase tracking-wider text-[10px]" for="name">Nombre completo</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined text-[20px] text-[#5a7a3a] absolute left-3.5 pointer-events-none">person</span>
<input style="padding-left: 2.75rem;" class="w-full !pl-11 pr-4 py-3.5 bg-[#EBF7D8] border border-[#d5eac0] rounded-xl focus:border-[#F97F2D] focus:ring-2 focus:ring-[#F97F2D]/20 transition-all outline-none text-sm text-[#121f05] placeholder:text-[#7c9960]"
       id="name" name="name" placeholder="Tu nombre" value="{{ old('name') }}" required type="text"/>
</div>
<p id="name-error" class="hidden text-xs text-error font-medium ml-1 mt-1 flex items-center gap-1">
  <span class="material-symbols-outlined text-[16px]">error</span>
  <span class="error-msg"></span>
</p>
</div>

<!-- Email Field -->
<div class="space-y-1.5">
<label class="block font-bold text-[#283E16] ml-1 uppercase tracking-wider text-[10px]" for="email">Correo electrónico</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined text-[20px] text-[#5a7a3a] absolute left-3.5 pointer-events-none">mail</span>
<input style="padding-left: 2.75rem;" class="w-full !pl-11 pr-4 py-3.5 bg-[#EBF7D8] border border-[#d5eac0] rounded-xl focus:border-[#F97F2D] focus:ring-2 focus:ring-[#F97F2D]/20 transition-all outline-none text-sm text-[#121f05] placeholder:text-[#7c9960]"
       id="email" name="email" placeholder="nombre@sena.edu.co" value="{{ old('email') }}" required type="email"/>
</div>
<p id="email-error" class="hidden text-xs text-error font-medium ml-1 mt-1 flex items-center gap-1">
  <span class="material-symbols-outlined text-[16px]">error</span>
  <span class="error-msg"></span>
</p>
</div>

<!-- Password Field -->
<div class="space-y-1.5">
<label class="block font-bold text-[#283E16] ml-1 uppercase tracking-wider text-[10px]" for="password">Contraseña</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined text-[20px] text-[#5a7a3a] absolute left-3.5 pointer-events-none">lock</span>
<input style="padding-left: 2.75rem; padding-right: 2.75rem;" class="w-full !pl-11 !pr-11 py-3.5 bg-[#EBF7D8] border border-[#d5eac0] rounded-xl focus:border-[#F97F2D] focus:ring-2 focus:ring-[#F97F2D]/20 transition-all outline-none text-sm text-[#121f05] placeholder:text-[#7c9960]"
       id="password" name="password" placeholder="Mínimo 8 caracteres" required type="password"/>
<button class="absolute right-3.5 flex items-center text-[#5a7a3a] hover:text-[#283E16]" type="button"
        onclick="togglePassword('password', this)">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
<p id="password-error" class="hidden text-xs text-error font-medium ml-1 mt-1 flex items-center gap-1">
  <span class="material-symbols-outlined text-[16px]">error</span>
  <span class="error-msg"></span>
</p>
</div>

<!-- Confirm Password Field -->
<div class="space-y-1.5">
<label class="block font-bold text-[#283E16] ml-1 uppercase tracking-wider text-[10px]" for="password_confirmation">Confirmar contraseña</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined text-[20px] text-[#5a7a3a] absolute left-3.5 pointer-events-none">lock_reset</span>
<input style="padding-left: 2.75rem; padding-right: 2.75rem;" class="w-full !pl-11 !pr-11 py-3.5 bg-[#EBF7D8] border border-[#d5eac0] rounded-xl focus:border-[#F97F2D] focus:ring-2 focus:ring-[#F97F2D]/20 transition-all outline-none text-sm text-[#121f05] placeholder:text-[#7c9960]"
       id="password_confirmation" name="password_confirmation" placeholder="Repite tu contraseña" required type="password"/>
<button class="absolute right-3.5 flex items-center text-[#5a7a3a] hover:text-[#283E16]" type="button"
        onclick="togglePassword('password_confirmation', this)">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
<p id="password_confirmation-error" class="hidden text-xs text-error font-medium ml-1 mt-1 flex items-center gap-1">
  <span class="material-symbols-outlined text-[16px]">error</span>
  <span class="error-msg"></span>
</p>
</div>

<!-- Submit Button -->
<button id="submit-btn" class="w-full bg-[#F97F2D] hover:bg-[#e06d1f] text-white font-headline font-bold py-3.5 rounded-xl shadow-md shadow-[#F97F2D]/25 active:scale-[0.98] transition-all flex items-center justify-center gap-2 mt-2 disabled:opacity-50 disabled:cursor-not-allowed disabled:pointer-events-none" type="submit" disabled>
<span>Registrarse</span>
<span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</button>
</form>

<!-- Footer Link -->
<p class="text-center mt-6 text-xs text-[#5a7a3a] font-medium">
    ¿Ya tienes una cuenta?
    <a class="text-[#F97F2D] font-bold hover:underline ml-1" href="{{ route('login') }}">Iniciar sesión</a>
</p>
</div>
</main>

@if (session('rechazo_beneficiario'))
<div id="beneficiary-rejection-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/55 p-4" role="dialog" aria-modal="true" aria-labelledby="beneficiary-rejection-title" aria-describedby="beneficiary-rejection-message">
    <div class="w-full max-w-6xl rounded-[1.75rem] bg-white px-6 py-6 text-center shadow-2xl sm:px-10">
        <span class="material-symbols-outlined text-4xl text-[#9b4500]" aria-hidden="true">do_not_disturb_on</span>
        <h2 id="beneficiary-rejection-title" class="mt-2 font-headline text-base font-extrabold text-[#121f05]">
            No haces parte del beneficio
        </h2>
        <p id="beneficiary-rejection-message" class="mt-2 text-xs leading-relaxed text-[#574237]">
            Tu cédula no está registrada como beneficiario activo del SENA. Consulta con coordinación o Bienestar al Aprendiz.
        </p>
        <button id="beneficiary-rejection-back" type="button" class="mt-5 w-full rounded-xl bg-gradient-to-r from-[#F97F2D] to-[#9b4500] py-3 text-sm font-bold text-[#121f05] transition-opacity hover:opacity-90">
            Atrás
        </button>
    </div>
</div>
@endif

<script>
function togglePassword(fieldId, btn) {
    const input = document.getElementById(fieldId);
    const icon  = btn.querySelector('.material-symbols-outlined');
    if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = 'visibility_off';
    } else {
        input.type = 'password';
        icon.textContent = 'visibility';
    }
}

const rejectionModal = document.getElementById('beneficiary-rejection-modal');
const rejectionBackButton = document.getElementById('beneficiary-rejection-back');
if (rejectionModal && rejectionBackButton) {
    rejectionBackButton.addEventListener('click', () => {
        rejectionModal.remove();
        document.getElementById('cedula')?.focus();
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('register-form');
    const submitBtn = document.getElementById('submit-btn');

    if (!form || !submitBtn) return;

    const fields = {
        cedula: {
            input: document.getElementById('cedula'),
            error: document.getElementById('cedula-error'),
            touched: false,
            validate: (val) => {
                const cleaned = (val || '').replace(/[^0-9]/g, '');
                if (!cleaned) return 'El número de cédula es obligatorio.';
                if (cleaned.length < 5) return 'La cédula debe tener al menos 5 dígitos numéricos.';
                return '';
            }
        },
        ficha: {
            input: document.getElementById('ficha'),
            error: document.getElementById('ficha-error'),
            touched: false,
            validate: (val) => {
                const cleaned = (val || '').replace(/[^0-9]/g, '');
                if (!cleaned) return 'La ficha del curso es obligatoria.';
                if (cleaned.length < 4) return 'La ficha debe tener al menos 4 dígitos.';
                if (cleaned.length > 10) return 'La ficha no puede tener más de 10 dígitos.';
                return '';
            }
        },
        name: {
            input: document.getElementById('name'),
            error: document.getElementById('name-error'),
            touched: false,
            validate: (val) => {
                if (!val.trim()) return 'El campo está vacío.';
                return '';
            }
        },
        email: {
            input: document.getElementById('email'),
            error: document.getElementById('email-error'),
            touched: false,
            validate: (val) => {
                if (!val.trim()) return 'El campo está vacío.';
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(val.trim())) return 'El email tiene formato inválido.';
                return '';
            }
        },
        password: {
            input: document.getElementById('password'),
            error: document.getElementById('password-error'),
            touched: false,
            validate: (val) => {
                if (!val) return 'El campo está vacío.';
                if (val.length < 8) return 'La contraseña debe tener al menos 8 caracteres.';
                return '';
            }
        },
        password_confirmation: {
            input: document.getElementById('password_confirmation'),
            error: document.getElementById('password_confirmation-error'),
            touched: false,
            validate: (val) => {
                if (!val) return 'El campo está vacío.';
                if (fields.password && fields.password.input && val !== fields.password.input.value) {
                    return 'Las contraseñas no coinciden.';
                }
                return '';
            }
        }
    };

    function updateFieldStatus(key) {
        const field = fields[key];
        if (!field || !field.input || !field.error) return true;

        const val = field.input.value;
        const errorMsg = field.validate(val);
        const hasError = errorMsg !== '';

        if (field.touched) {
            const errorMsgEl = field.error.querySelector('.error-msg');
            if (hasError) {
                field.input.classList.add('!border-error', '!focus:ring-error');
                field.input.classList.remove('border-transparent');
                if (errorMsgEl) errorMsgEl.textContent = errorMsg;
                field.error.classList.remove('hidden');
            } else {
                field.input.classList.remove('!border-error', '!focus:ring-error');
                field.input.classList.add('border-transparent');
                if (errorMsgEl) errorMsgEl.textContent = '';
                field.error.classList.add('hidden');
            }
        }

        return !hasError;
    }

    function checkFormValidity() {
        let isFormValid = true;

        Object.keys(fields).forEach(key => {
            const field = fields[key];
            if (!field.input) return;
            const errorMsg = field.validate(field.input.value);
            if (errorMsg !== '') {
                isFormValid = false;
            }
        });

        if (isFormValid) {
            submitBtn.removeAttribute('disabled');
        } else {
            submitBtn.setAttribute('disabled', 'disabled');
        }
    }

    Object.keys(fields).forEach(key => {
        const field = fields[key];
        if (!field.input) return;

        field.input.addEventListener('input', () => {
            field.touched = true;
            updateFieldStatus(key);
            if (key === 'password' && fields.password_confirmation && fields.password_confirmation.touched) {
                updateFieldStatus('password_confirmation');
            }
            checkFormValidity();
        });

        field.input.addEventListener('blur', () => {
            field.touched = true;
            updateFieldStatus(key);
            checkFormValidity();
        });
    });

    form.addEventListener('submit', (e) => {
        let allValid = true;

        Object.keys(fields).forEach(key => {
            const field = fields[key];
            if (field.input) {
                field.touched = true;
                const isValid = updateFieldStatus(key);
                if (!isValid) allValid = false;
            }
        });

        checkFormValidity();

        if (!allValid) {
            e.preventDefault();
        }
    });

    Object.keys(fields).forEach(key => {
        const field = fields[key];
        if (field.input && field.input.value.trim() !== '') {
            field.touched = true;
            updateFieldStatus(key);
        }
    });

    checkFormValidity();
});
</script>
</body></html>
