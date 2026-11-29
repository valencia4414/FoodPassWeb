<!DOCTYPE html>
<html class="light" lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Menú Digital - FoodPass</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        'fp-orange': '#F97F2D',
                        'fp-green': '#2F9B34',
                        'fp-bronze': '#C45A1B',
                        'fp-darkgreen': '#283E16',
                        'fp-sidebar': '#283E16',
                        'fp-bg': '#F9FBF7',
                        'fp-card-light': '#EBF7E7'
                    },
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="bg-fp-bg text-fp-darkgreen antialiased h-screen overflow-hidden flex" x-data="menuApp(@js($conteoPlatillos), @js($momentoActivo))">
    @include('partials.sidebar')

    <div class="ml-64 flex-1 flex flex-col h-screen w-full relative">

        <header class="h-16 bg-white/90 backdrop-blur-md border-b border-gray-200/60 flex items-center justify-between px-8 sticky top-0 z-10 w-full">
            <div class="relative w-96">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">search</span>
                <input type="text" x-model="busqueda" placeholder="Buscar platillos o ingredientes..."
                    class="w-full bg-fp-bg border border-gray-200 text-sm rounded-full py-2 pl-10 pr-4 focus:outline-none focus:ring-2 focus:ring-fp-orange/50 transition-shadow">
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8 pb-20">

            <!-- Hero -->
            <section class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <div class="lg:col-span-2 relative rounded-3xl overflow-hidden h-64 shadow-md group">
                    <img x-show="platilloHeroActual" x-cloak src="{{ asset('img/imagen (1).jpg') }}"
                        :alt="platilloHeroActual ? platilloHeroActual.nombre : ''" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div x-show="platilloHeroActual" x-cloak class="absolute inset-0 bg-gradient-to-r from-black/85 via-black/50 to-transparent"></div>

                    <div x-show="platilloHeroActual" x-cloak class="relative h-full flex flex-col justify-center p-8 lg:w-2/3">
                        <div class="inline-block px-3 py-1 bg-fp-orange text-white text-[10px] font-bold uppercase tracking-wider rounded-md mb-3 self-start">
                            Plato Recomendado del Día</div>
                        <h2 x-text="platilloHeroActual ? platilloHeroActual.nombre : ''" class="text-3xl font-bold text-white leading-tight mb-2"></h2>
                        <p x-text="platilloHeroActual ? platilloHeroActual.descripcion : ''" class="text-white/80 text-xs mb-4 max-w-md line-clamp-2"></p>

                        <button
                            @click="platilloHeroActual && abrirDetalle({
                                id: platilloHeroActual.id,
                                nombre: platilloHeroActual.nombre,
                                descripcion: platilloHeroActual.descripcion,
                                categoria: platilloHeroActual.momento,
                                ingredientes: '',
                                imagen: '{{ asset('img/imagen (1).jpg') }}',
                                disponible: platilloHeroActual.disponible
                            })"
                            class="bg-fp-orange hover:bg-fp-bronze text-white px-6 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2 self-start transition-colors">
                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                            Ver detalles
                        </button>
                    </div>
                    <div x-show="!platilloHeroActual" x-cloak class="relative h-full flex items-center justify-center p-8 text-center text-sm text-gray-500">
                        No hay un platillo recomendado para este tiempo de comida todavía.
                    </div>
                </div>

                <div class="flex flex-col gap-4 h-64">
                    <div class="bg-fp-card-light rounded-3xl p-6 shadow-sm flex-1 flex flex-col justify-center border border-[#d2ebaf]">
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="font-bold text-base text-fp-darkgreen">Beneficio SENA</h3>
                            <span class="material-symbols-outlined text-fp-green">verified</span>
                        </div>
                        <p class="text-fp-darkgreen/80 text-xs">Reclama 1 almuerzo diario con tu QR.</p>
                    </div>
                </div>
            </section>

            <!-- Menú -->
            <section>
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-fp-darkgreen mb-1">Menú Digital</h2>
                        <p class="text-gray-500 text-xs">Selecciona tus alimentos frescos de la cafetería.</p>
                    </div>

                    <div class="flex items-center gap-2 p-1.5 bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto">
                        <button @click="momentoFiltro = 'desayuno'"
                            :class="momentoFiltro === 'desayuno' ? 'bg-fp-green text-white font-semibold' : 'text-gray-600 hover:text-fp-darkgreen'"
                            class="px-4 py-1.5 text-xs rounded-lg transition-colors">Desayuno</button>
                        <button @click="momentoFiltro = 'almuerzo'"
                            :class="momentoFiltro === 'almuerzo' ? 'bg-fp-green text-white font-semibold' : 'text-gray-600 hover:text-fp-darkgreen'"
                            class="px-4 py-1.5 text-xs rounded-lg transition-colors">Almuerzo</button>
                        <button @click="momentoFiltro = 'refrigerio'"
                            :class="momentoFiltro === 'refrigerio' ? 'bg-fp-green text-white font-semibold' : 'text-gray-600 hover:text-fp-darkgreen'"
                            class="px-4 py-1.5 text-xs rounded-lg transition-colors">Refrigerio</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @forelse($platillos as $platillo)
                        @php
                            $imgPath = $platillo->imagen
                                ? asset('storage/' . $platillo->imagen)
                                : asset('img/imagen (' . ((($loop->iteration - 1) % 12) + 1) . ').jpg');
                        @endphp
                        <div x-show="cumpleFiltro('{{ $platillo->momento }}', '{{ strtolower($platillo->nombre) }}', '{{ strtolower($platillo->descripcion) }}')"
                            class="bg-white rounded-3xl p-4 shadow-sm border border-gray-100 hover:shadow-md transition-all flex flex-col justify-between relative group">

                            <div class="relative w-full h-40 rounded-2xl overflow-hidden mb-3 cursor-pointer"
                                @click="abrirDetalle({ id: {{ $platillo->id }}, nombre: '{{ addslashes($platillo->nombre) }}', descripcion: '{{ addslashes($platillo->descripcion) }}', categoria: '{{ $platillo->categoria }}', ingredientes: '{{ addslashes($platillo->ingredientes ?? '') }}', imagen: '{{ $imgPath }}', disponible: {{ $platillo->disponible ? 'true' : 'false' }} })">

                                <img src="{{ $imgPath }}" alt="{{ $platillo->nombre }}" loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 {{ !$platillo->disponible ? 'grayscale opacity-60' : '' }}">

                                <span class="absolute top-3 left-3 px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-fp-darkgreen text-white">
                                    {{ str_replace('_', ' ', $platillo->categoria) }}
                                </span>

                                @if(!$platillo->disponible)
                                    <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                                        <span class="px-3 py-1 bg-red-600 text-white text-xs font-bold uppercase tracking-wider rounded-lg shadow-md">AGOTADO</span>
                                    </div>
                                @endif
                            </div>

                            <div>
                                <h3 @click="abrirDetalle({ id: {{ $platillo->id }}, nombre: '{{ addslashes($platillo->nombre) }}', descripcion: '{{ addslashes($platillo->descripcion) }}', categoria: '{{ $platillo->categoria }}', ingredientes: '{{ addslashes($platillo->ingredientes ?? '') }}', imagen: '{{ $imgPath }}', disponible: {{ $platillo->disponible ? 'true' : 'false' }} })"
                                    class="font-bold text-fp-darkgreen mb-1 line-clamp-1 cursor-pointer hover:text-fp-orange transition-colors">
                                    {{ $platillo->nombre }}
                                </h3>
                                <p class="text-xs text-gray-500 mb-4 line-clamp-2">{{ $platillo->descripcion }}</p>
                            </div>

                            <div class="flex items-center justify-end pt-2 border-t border-gray-50 mt-auto">
                                <button @click="abrirDetalle({ id: {{ $platillo->id }}, nombre: '{{ addslashes($platillo->nombre) }}', descripcion: '{{ addslashes($platillo->descripcion) }}', categoria: '{{ $platillo->categoria }}', ingredientes: '{{ addslashes($platillo->ingredientes ?? '') }}', imagen: '{{ $imgPath }}', disponible: {{ $platillo->disponible ? 'true' : 'false' }} })"
                                    class="bg-fp-orange hover:bg-fp-bronze text-white px-4 py-1.5 rounded-lg text-xs font-semibold transition-colors flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">visibility</span> Ver detalles
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-12 text-center text-gray-400">No hay platillos registrados en el sistema.</div>
                    @endforelse
                </div>
                @if($platillos->isNotEmpty())
                    <div x-show="(conteoPlatillos[momentoFiltro] || 0) === 0" x-cloak class="py-12 text-center text-gray-400">
                        No hay platillos asignados a este tiempo de comida todavía.
                    </div>
                @endif
            </section>
        </main>
    </div>

    <!-- MODAL Detalle del Platillo -->
    <div x-show="modalDetalle" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4" x-transition>
        <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl relative" @click.away="modalDetalle = false">

            <button @click="modalDetalle = false" class="absolute top-4 right-4 bg-white/80 rounded-full p-1.5 text-gray-600 hover:text-black z-10">
                <span class="material-symbols-outlined">close</span>
            </button>

            <template x-if="platilloSeleccionado">
                <div>
                    <div class="h-56 relative">
                        <img :src="platilloSeleccionado.imagen" class="w-full h-full object-cover">
                        <span class="absolute bottom-3 left-4 px-3 py-1 bg-fp-orange text-white text-xs font-bold rounded-md uppercase" x-text="platilloSeleccionado.categoria"></span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-fp-darkgreen mb-2" x-text="platilloSeleccionado.nombre"></h3>
                        <p class="text-sm text-gray-600 mb-4" x-text="platilloSeleccionado.descripcion"></p>

                        <div class="mb-6 bg-fp-bg p-4 rounded-xl border border-gray-100">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-fp-darkgreen mb-1">Ingredientes:</h4>
                            <p class="text-xs text-gray-500" x-text="platilloSeleccionado.ingredientes || 'Ingredientes frescos seleccionados del día.'"></p>
                        </div>

                        <button @click="modalDetalle = false"
                            class="w-full font-bold py-3 rounded-xl transition-colors flex items-center justify-center gap-2 bg-fp-darkgreen hover:bg-black text-white">
                            <span class="material-symbols-outlined">close</span>
                            <span>Cerrar</span>
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <script>
        function menuApp(conteoPlatillos, momentoActivo) {
            return {
                busqueda: '',
                momentoFiltro: momentoActivo,
                conteoPlatillos: conteoPlatillos,
                modalDetalle: false,
                platilloSeleccionado: null,
                platillos: @js($platillosParaHero),

                get platilloHeroActual() {
                    const platillosDelMomento = this.platillos.filter(p => p.momento === this.momentoFiltro);
                    return platillosDelMomento.find(p => p.disponible) || platillosDelMomento[0] || null;
                },

                cumpleFiltro(momento, nombre, desc) {
                    const coincideMomento = momento === this.momentoFiltro;
                    const coincideTexto = nombre.includes(this.busqueda.toLowerCase())
                        || desc.includes(this.busqueda.toLowerCase());
                    return coincideMomento && coincideTexto;
                },

                abrirDetalle(platillo) {
                    this.platilloSeleccionado = platillo;
                    this.modalDetalle = true;
                }
            }
        }
    </script>
</body>
</html>
