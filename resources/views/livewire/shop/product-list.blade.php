{{-- Listado de productos de la tienda con filtros, búsqueda y paginación --}}
<div x-data="{ filtersOpen: false }" x-on:set-buscar.window="$wire.set('buscar', $event.detail.value)">

    @php
        $activeCount = count($categorias)
            + ($precioMin !== '' ? 1 : 0)
            + ($precioMax !== '' ? 1 : 0)
            + ($orden !== '' ? 1 : 0);
    @endphp

    {{-- Barra superior: contador + botón filtros --}}
    <div class="flex items-center justify-between gap-3 mb-4">
        <p class="text-sm text-gray-500 dark:text-gray-400">
            <span class="font-semibold text-gray-800 dark:text-gray-200">{{ $total }}</span>
            {{ $total === 1 ? 'producto' : 'productos' }}
        </p>

        <button @click="filtersOpen = true"
                class="flex items-center gap-2 text-sm font-medium border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 rounded-full px-4 py-2 hover:border-gold-400 dark:hover:border-gold-500 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h18M7 12h10M11 20h2"/>
            </svg>
            Filtros
            @if($activeCount > 0)
                <span class="bg-gold-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">{{ $activeCount }}</span>
            @endif
        </button>
    </div>

    <x-filter-drawer
        :total="$total"
        :categorias="$categorias"
        :orden="$orden"
        :precioMin="$precioMin"
        :precioMax="$precioMax"
        :categoryOpciones="$categoryOpciones"
        :activeCount="$activeCount"
        :mobileOffset="true" />

    {{-- Grid de productos --}}
    @if($products->isEmpty())
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-16 text-center">
            <div class="flex justify-center mb-6">
                <div class="bg-gold-100 dark:bg-gold-900/30 rounded-full p-6">
                    <svg class="w-12 h-12 text-gold-400 dark:text-gold-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                    </svg>
                </div>
            </div>
            <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">No hay productos disponibles</h3>
            @if(!empty($categorias) || !empty($buscar) || $precioMin !== '' || $precioMax !== '')
                <button wire:click="clearAll"
                        class="mt-4 inline-flex items-center gap-2 bg-indigo-600 text-white px-8 py-3 rounded-full shadow-lg hover:bg-indigo-700 transition duration-200 font-medium text-sm">
                    Limpiar filtros
                </button>
            @endif
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($products as $product)
                <x-product-card
                    :product="$product"
                    :detailUrl="route('store.show', $product)"
                    :userUrl="$product->user ? route('users.profile', $product->user) : null"
                    variant="shop"
                    :loadTrigger="$loop->index === count($products) - 15" />
            @endforeach
        </div>

        {{-- Spinner de carga --}}
        @if($hasMore)
            <div class="mt-8 flex flex-col items-center gap-4">
                <div class="w-7 h-7 border-2 border-gold-400 border-t-transparent rounded-full animate-spin"></div>
            </div>
        @endif
    @endif
</div>
