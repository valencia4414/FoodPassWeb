<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centro de Ayuda - FoodPass</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #E8F7D4; color: #333; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">
    @include('partials.sidebar')

    <main class="ml-64 flex-1 flex flex-col h-full overflow-y-auto bg-[#E8F7D4]">
        <div class="max-w-2xl mx-auto w-full pt-10 pb-24 px-6">
            
            <h1 class="text-[26px] font-extrabold text-gray-800 mb-1">¿Cómo podemos ayudarte?</h1>
            <p class="text-sm text-gray-600 mb-8">Encuentra respuestas rápidas o consulta nuestros canales de atención.</p>

            <!-- Buscador -->
            <div class="relative mb-8">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">search</span>
                <input type="text" placeholder="Buscar ayuda" class="w-full bg-[#EBF7D8] border border-[#d5eac0] rounded-2xl py-4 pl-12 pr-4 text-sm font-medium text-gray-700 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#9b4500]/20">
            </div>

            <!-- Opciones -->
            <div class="space-y-4">
                <a href="#" class="bg-white rounded-2xl p-4 flex items-center justify-between shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-[#EBF7D8] flex items-center justify-center text-[#9b4500]">
                            <span class="material-symbols-outlined text-[24px]">menu_book</span>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-sm">Preguntas frecuentes</p>
                            <p class="text-xs text-gray-500 mt-0.5">Consulta las dudas más comunes.</p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-gray-400">chevron_right</span>
                </a>

                <a href="{{ route('perfil.soporte') }}" class="bg-white rounded-2xl p-4 flex items-center justify-between shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-[#EBF7D8] flex items-center justify-center text-[#9b4500]">
                            <span class="material-symbols-outlined text-[24px]">headset_mic</span>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-sm">Contactar soporte</p>
                            <p class="text-xs text-gray-500 mt-0.5">Nuestro equipo está listo para ayudarte.</p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-gray-400">chevron_right</span>
                </a>

                <a href="mailto:soporte@foodpass.com" class="bg-white rounded-2xl p-4 flex items-center justify-between shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-[#EBF7D8] flex items-center justify-center text-[#9b4500]">
                            <span class="material-symbols-outlined text-[24px]">mail</span>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-sm">Correo electrónico</p>
                            <p class="text-xs text-gray-500 mt-0.5">soporte@foodpass.com</p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-gray-400">chevron_right</span>
                </a>

                <a href="tel:+573001234567" class="bg-white rounded-2xl p-4 flex items-center justify-between shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-[#EBF7D8] flex items-center justify-center text-[#9b4500]">
                            <span class="material-symbols-outlined text-[24px]">phone_in_talk</span>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-sm">Teléfono</p>
                            <p class="text-xs text-gray-500 mt-0.5">+57 300 123 4567</p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-gray-400">chevron_right</span>
                </a>
            </div>
        </div>
    </main>
</body>
</html>