<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FoodPass')</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <!-- Tailwind y Fuentes (RNF10 - Consistencia) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
        /* Paleta FoodPass — igual al móvil */
        :root {
            --fp-orange:      #F97F2D;
            --fp-orange-dark: #e06d1f;
            --fp-green-dark:  #283E16;
            --fp-green-mid:   #3a5a1c;
            --fp-green-light: #e8f5d9;
            --fp-green-bg:    #E8F7D4;
            --fp-border:      #c8e6a0;
            --fp-text:        #121f05;
            --fp-text-muted:  #5a7a3a;
        }
        body { background-color: var(--fp-green-bg); font-family: 'Inter', sans-serif; color: var(--fp-text); }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <!-- Sidebar Reutilizable (RNF06) -->
    @include('partials.sidebar')

    <div class="ml-64 flex-1 flex flex-col overflow-hidden">
        <!-- Header Reutilizable (RNF06) -->
        @include('partials.header')

        <!-- Notificaciones Toast (RF07) -->
        @include('partials.toast')

        <!-- Contenido Dinámico -->
        <main class="flex-1 overflow-y-auto p-4 md:p-8">
            @yield('content')
        </main>
    </div>

    <!-- Script Global para Spinners en botones (RNF07) -->
    <script>
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                const btn = this.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<span class="animate-spin mr-2">⏳</span> Procesando...';
                }
            });
        });
    </script>
</body>
</html>