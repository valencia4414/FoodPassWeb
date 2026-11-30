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
                    "surface": "#E8F7D4",
                    "surface-container-low": "#EBF7D8",
                    "primary": "#F97F2D",
                    "error": "#ba1a1a",
            },
            "fontFamily": {
                    "headline": ["Plus Jakarta Sans"],
                    "body": ["Inter"],
            }
          },
        },
      }
    </script>
<style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-headline { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-white text-[#121f05] min-h-screen flex items-center justify-center p-4 py-10 relative overflow-y-auto">
<div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
<div class="absolute -top-32 -right-32 w-80 h-80 bg-[#E8F7D4]/60 rounded-full blur-3xl"></div>
<div class="absolute -bottom-32 -left-32 w-80 h-80 bg-[#F97F2D]/10 rounded-full blur-3xl"></div>
</div>

<main class="w-full max-w-md relative z-10">
<div class="bg-white rounded-[2rem] p-8 sm:p-10 shadow-[0_12px_40px_rgba(40,62,22,0.08)] border border-[#E8F7D4]">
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

<form action="{{ route('register.post') }}" method="POST" class="space-y-5" id="register-form" novalidate>
@csrf

@if ($errors->any() && !session('rechazo_beneficiario'))
<div class="px-4 py-3 bg-red-100 text-red-800 rounded-xl text-sm font-semibold flex items-center gap-2">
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
<p id="cedula-error" class="hidden text-xs text-red-600 font-medium ml-1 mt-1 flex items-center gap-1">
  <span class="material-symbols-outlined text-[16px]">error</span>
  <span class="error-msg"></span>
</p>
</div>

<!-- Ficha Field -->
<div class="space-y-1.5">
<label class="block font-bold text-[#283E16] ml-1 uppercase tracking-wider text-[10px]" for="ficha">Ficha del curso</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined text-[20px] text-[#5a7a3a] absolute left-3.5 pointer-events-none">school</span>
<input style="padding-left: 2.75rem;" class="w-full !pl-11 pr-4 py-3.5 bg-[#EBF7D8] border border-[#d5eac0] rounded-xl focus:border-[#F97F2D] focus:ring-2 focus:ring-[#F97F2D]/20 transition-all outline-none text-sm text-[#121f05] placeholder:text-[#7c9960]"
       id="ficha" name="ficha" placeholder="Ej: 3177645" value="{{ old('ficha') }}" inputmode="numeric" required type="text"/>
</div>
<p id="ficha-error" class="hidden text-xs text-red-600 font-medium ml-1 mt-1 flex items-center gap-1">
  <span class="material-symbols-outlined text-[16px]">error</span>
  <span class="error-msg"></span>
</p>
</div>

<!-- Name Field -->
<div class="space-y-1.5">
<label class="block font-bold text-[#283E16] ml-1 uppercase tracking-wider text-[10px]" for="name">Nombre completo</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined text-[20px] text-[#5a7a3a] absolute left-3.5 pointer-events-none">person</span>
<input style="padding-left: 2.75rem;" class="w-full !pl-11 pr-4 py-3.5 bg-[#EBF7D8] border border-[#d5eac0] rounded-xl focus:border-[#F97F2D] focus:ring-2 focus:ring-[#F97F2D]/20 transition-all outline-none text-sm text-[#121f05] placeholder:text-[#7c9960]"
       id="name" name="name" placeholder="Tu nombre" value="{{ old('name') }}" required type="text"/>
</div>
</div>

<!-- Email Field -->
<div class="space-y-1.5">
<label class="block font-bold text-[#283E16] ml-1 uppercase tracking-wider text-[10px]" for="email">Correo electrónico</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined text-[20px] text-[#5a7a3a] absolute left-3.5 pointer-events-none">mail</span>
<input style="padding-left: 2.75rem;" class="w-full !pl-11 pr-4 py-3.5 bg-[#EBF7D8] border border-[#d5eac0] rounded-xl focus:border-[#F97F2D] focus:ring-2 focus:ring-[#F97F2D]/20 transition-all outline-none text-sm text-[#121f05] placeholder:text-[#7c9960]"
       id="email" name="email" placeholder="nombre@sena.edu.co" value="{{ old('email') }}" required type="email"/>
</div>
</div>

<!-- Password Field -->
<div class="space-y-1.5">
<label class="block font-bold text-[#283E16] ml-1 uppercase tracking-wider text-[10px]" for="password">Contraseña</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined text-[20px] text-[#5a7a3a] absolute left-3.5 pointer-events-none">lock</span>
<input style="padding-left: 2.75rem; padding-right: 2.75rem;" class="w-full !pl-11 !pr-11 py-3.5 bg-[#EBF7D8] border border-[#d5eac0] rounded-xl focus:border-[#F97F2D] focus:ring-2 focus:ring-[#F97F2D]/20 transition-all outline-none text-sm text-[#121f05] placeholder:text-[#7c9960]"
       id="password" name="password" placeholder="Mínimo 8 caracteres" required type="password"/>
</div>
</div>

<!-- Confirm Password Field -->
<div class="space-y-1.5">
<label class="block font-bold text-[#283E16] ml-1 uppercase tracking-wider text-[10px]" for="password_confirmation">Confirmar contraseña</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined text-[20px] text-[#5a7a3a] absolute left-3.5 pointer-events-none">lock_reset</span>
<input style="padding-left: 2.75rem; padding-right: 2.75rem;" class="w-full !pl-11 !pr-11 py-3.5 bg-[#EBF7D8] border border-[#d5eac0] rounded-xl focus:border-[#F97F2D] focus:ring-2 focus:ring-[#F97F2D]/20 transition-all outline-none text-sm text-[#121f05] placeholder:text-[#7c9960]"
       id="password_confirmation" name="password_confirmation" placeholder="Repite tu contraseña" required type="password"/>
</div>
</div>

<button id="submit-btn" class="w-full bg-[#F97F2D] hover:bg-[#e06d1f] text-white font-headline font-bold py-3.5 rounded-xl shadow-md shadow-[#F97F2D]/25 active:scale-[0.98] transition-all flex items-center justify-center gap-2 mt-2 disabled:opacity-50 disabled:cursor-not-allowed disabled:pointer-events-none" type="submit">
<span>Registrarse</span>
<span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</button>
</form>

<p class="text-center mt-6 text-xs text-[#5a7a3a] font-medium">
    ¿Ya tienes una cuenta?
    <a class="text-[#F97F2D] font-bold hover:underline ml-1" href="{{ route('login') }}">Iniciar sesión</a>
</p>
</div>
</main>

@if (session('rechazo_beneficiario'))
<div id="beneficiary-rejection-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/55 p-4">
    <div class="w-full max-w-md rounded-[1.75rem] bg-white px-6 py-6 text-center shadow-2xl">
        <span class="material-symbols-outlined text-4xl text-[#9b4500]">do_not_disturb_on</span>
        <h2 class="mt-2 font-headline text-base font-extrabold text-[#121f05]">No haces parte del beneficio</h2>
        <p class="mt-2 text-xs leading-relaxed text-[#574237]">Tu cédula no está registrada como beneficiario activo del SENA.</p>
        <button onclick="document.getElementById('beneficiary-rejection-modal').remove()" type="button" class="mt-5 w-full rounded-xl bg-gradient-to-r from-[#F97F2D] to-[#9b4500] py-3 text-sm font-bold text-white">Atrás</button>
    </div>
</div>
@endif
</body></html>