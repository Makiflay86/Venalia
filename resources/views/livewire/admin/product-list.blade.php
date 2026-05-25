{{-- Listado de productos del panel de administración con filtros y acciones --}}
<div x-data="{ filtersOpen: false }">

    @php
        $activeCount = count($categorias)
            + ($estado !== '' ? 1 : 0)
            + ($precioMin !== '' ? 1 : 0)
            + ($precioMax !== '' ? 1 : 0)
            + ($orden !== '' ? 1 : 0);
    @endphp

    {{-- Barra superior: buscador + contador + botón filtros --}}
    <div class="flex items-center gap-3 mb-4">
        <div class="relative flex-1">
            <input wire:model.live.debounce.300ms="buscar"
                   type="text"
                   placeholder="Buscar por nombre o descripción..."
                   class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 rounded-full focus:outline-none focus:ring-2 focus:ring-gold-400 transition placeholder-gray-400 dark:placeholder-gray-500">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
            </svg>
        </div>

        <p class="text-sm text-gray-500 dark:text-gray-400 shrink-0">
            <span class="font-semibold text-gray-800 dark:text-gray-200">{{ $total }}</span>
            {{ $total === 1 ? 'producto' : 'productos' }}
        </p>

        <button @click="filtersOpen = true"
                class="flex items-center gap-2 text-sm font-medium border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 rounded-full px-4 py-2 hover:border-gold-400 dark:hover:border-gold-500 transition shrink-0">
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
        :activeCount="$activeCount">
        <x-slot name="extraFilters">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500 mb-3">Estado</p>
                <div class="flex flex-col gap-2">
                    @foreach(['' => 'Todos', 'activo' => 'Activo', 'reservado' => 'Reservado', 'vendido' => 'Vendido', 'inactivo' => 'Inactivo'] as $value => $label)
                        <button wire:click="$set('estado', '{{ $value }}')"
                                class="text-left text-sm px-4 py-2.5 rounded-xl transition font-medium
                                    {{ $estado === $value
                                        ? 'bg-gold-500 text-white'
                                        : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>
        </x-slot>
    </x-filter-drawer>

    {{-- GRID DE PRODUCTOS --}}
    @if($products->isEmpty())
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-16 text-center transition-colors duration-300">
            <div class="flex justify-center mb-6">
                <div class="bg-gold-100 dark:bg-gold-900/30 rounded-full p-6">
                    <svg class="w-12 h-12 text-gold-400 dark:text-gold-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                    </svg>
                </div>
            </div>
            @if($buscar !== '' || !empty($categorias) || $estado !== '' || $precioMin !== '' || $precioMax !== '')
                <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">Sin resultados</h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm mb-8">
                    No hay productos que coincidan con los filtros aplicados.
                </p>
                <button wire:click="clearAll"
                        class="inline-flex items-center gap-2 bg-gold-600 text-white px-8 py-3 rounded-full shadow-lg hover:bg-gold-700 transition duration-200 font-medium">
                    Limpiar filtros
                </button>
            @else
                <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">Sin productos todavía</h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm mb-8">
                    Aún no has añadido ningún producto. ¡Crea el primero ahora!
                </p>
                <a href="{{ route('products.create') }}"
                   class="inline-flex items-center gap-2 bg-gold-600 text-white px-8 py-3 rounded-full shadow-lg hover:bg-gold-700 transition duration-200 font-medium"
                   wire:navigate.hover>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Crear primer producto
                </a>
            @endif
        </div>
    @else
        {{-- GRID DE TARJETAS DE PRODUCTOS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($products as $product)
                <x-product-card
                    :product="$product"
                    :detailUrl="route('products.show', $product)"
                    :userUrl="$product->user ? route('admin.users.show', $product->user) : null"
                    variant="admin"
                    :loadTrigger="$loop->index === count($products) - 15"
                    :navigate="true" />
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
