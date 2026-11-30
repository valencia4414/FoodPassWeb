<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notificaciones - FoodPass</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#f4fbe9] text-gray-800">
    <main class="mx-auto max-w-4xl px-4 py-10">
        <div class="mb-6 flex items-center justify-between gap-4">
            <div>
                <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-green-900 hover:underline">Volver al inicio</a>
                <h1 class="mt-2 text-3xl font-bold">Notificaciones</h1>
            </div>
            <form method="POST" action="{{ route('notificaciones.leer') }}">
                @csrf
                <button class="rounded-lg bg-green-900 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">
                    Marcar todas como leídas
                </button>
            </form>
        </div>

        @if(session('success'))
            <p class="mb-4 rounded-lg bg-green-100 p-3 text-green-800">{{ session('success') }}</p>
        @endif

        <section class="space-y-3">
            @forelse($notifications as $notification)
                <article class="rounded-xl border border-green-100 bg-white p-5 shadow-sm {{ empty($notification['leida']) ? 'border-l-4 border-l-orange-400' : '' }}">
                    <h2 class="font-bold">{{ $notification['titulo'] ?? 'Notificación' }}</h2>
                    <p class="mt-1 text-sm text-gray-600">{{ $notification['mensaje'] ?? '' }}</p>
                    <time class="mt-3 block text-xs text-gray-400">
                        {{ isset($notification['created_at']) ? \Carbon\Carbon::parse($notification['created_at'])->format('d/m/Y H:i') : '' }}
                    </time>
                </article>
            @empty
                <p class="rounded-xl bg-white p-8 text-center text-gray-500">No tienes notificaciones.</p>
            @endforelse
        </section>
    </main>
</body>
</html>
