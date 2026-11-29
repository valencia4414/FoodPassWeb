<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactar Soporte - FoodPass</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #E8F7D4; color: #333; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">
    @include('partials.sidebar')

    <main class="ml-64 flex-1 flex flex-col h-full bg-[#E8F7D4]">
        
        <!-- Header del Chat -->
        <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-6 shrink-0 z-10 shadow-sm">
            <div class="flex items-center gap-3">
                <a href="{{ route('perfil') }}" class="p-1.5 text-gray-500 hover:bg-gray-100 rounded-full transition-colors">
                    <span class="material-symbols-outlined text-[24px]">arrow_back</span>
                </a>
                <div class="relative">
                    <div class="w-10 h-10 bg-[#F97F2D] rounded-full flex items-center justify-center text-white">
                        <span class="material-symbols-outlined text-[22px]">support_agent</span>
                    </div>
                    <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></span>
                </div>
                <div>
                    <h1 class="font-bold text-gray-800 text-sm leading-tight">Soporte FoodPass</h1>
                    <p class="text-[11px] text-green-600 font-medium">En línea · Respuesta inmediata</p>
                </div>
            </div>
            <div class="bg-green-100 text-green-800 text-[10px] font-bold px-2 py-1 rounded-md">
                #4821
            </div>
        </header>

        <!-- Área de mensajes -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6">
            
            <!-- Mensaje del bot -->
            <div class="flex flex-col items-start max-w-md">
                <div class="bg-white p-4 rounded-2xl rounded-tl-sm shadow-sm text-sm text-gray-700 leading-relaxed">
                    ¡Hola! Soy el asistente virtual de FoodPass 🏢<br><br>
                    Estoy aquí para ayudarte con cualquier duda sobre tu cuenta, pedidos o beneficios. Selecciona una opción rápida o escríbeme directamente.
                </div>
                <span class="text-[10px] text-gray-500 mt-1 ml-1">04:11 p. m.</span>
            </div>

            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Temas Frecuentes</p>
            
            <!-- Opciones rápidas -->
            <div class="space-y-2 max-w-md">
                <button class="w-full bg-white p-3 rounded-xl shadow-sm flex items-center justify-between hover:bg-gray-50 transition-colors">
                    <span class="text-sm font-medium text-gray-800">💳 Solicitar reembolso</span>
                    <span class="material-symbols-outlined text-gray-400 text-[18px]">chevron_right</span>
                </button>
                <button class="w-full bg-white p-3 rounded-xl shadow-sm flex items-center justify-between hover:bg-gray-50 transition-colors">
                    <span class="text-sm font-medium text-gray-800">⭐ Dudas sobre mi plan</span>
                    <span class="material-symbols-outlined text-gray-400 text-[18px]">chevron_right</span>
                </button>
                <button class="w-full bg-white p-3 rounded-xl shadow-sm flex items-center justify-between hover:bg-gray-50 transition-colors">
                    <span class="text-sm font-medium text-gray-800">🔧 Problema con contraseña</span>
                    <span class="material-symbols-outlined text-gray-400 text-[18px]">chevron_right</span>
                </button>
                <button class="w-full bg-white p-3 rounded-xl shadow-sm flex items-center justify-between hover:bg-gray-50 transition-colors">
                    <span class="text-sm font-medium text-gray-800">📦 Estado de mi pedido</span>
                    <span class="material-symbols-outlined text-gray-400 text-[18px]">chevron_right</span>
                </button>
            </div>

        </div>

        <!-- Input de texto -->
        <div class="p-4 bg-white border-t border-gray-200 shrink-0">
            <form action="{{ route('soporte.store') }}" method="POST" class="flex items-center gap-3">
                @csrf
                <!-- Para que funcione como ticket rápido -->
                <input type="hidden" name="asunto" value="Consulta desde Chat Rápido">
                <input type="text" name="descripcion" required placeholder="Escribe tu consulta..." class="flex-1 bg-[#EBF7D8] border border-[#d5eac0] rounded-full py-3 px-5 text-sm focus:outline-none focus:ring-2 focus:ring-[#F97F2D]/30 text-gray-700">
                <button type="submit" class="w-12 h-12 bg-[#283E16] text-white rounded-full flex items-center justify-center shadow-md hover:bg-black transition-colors shrink-0">
                    <span class="material-symbols-outlined text-[20px]">send</span>
                </button>
            </form>
        </div>

    </main>
</body>
</html>