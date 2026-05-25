{{-- Tarjeta de producto reutilizable para la tienda y el panel de administración --}}
@props([
    'product',
    'detailUrl',
    'userUrl'     => null,
    'variant'     => 'shop',
    'loadTrigger' => false,
    'navigate'    => false,
])

@php
    $isAdmin = $variant === 'admin';
    $dimmed  = $product->isSold() || $product->isReserved() || ($isAdmin && $product->estado === 'inactivo');
@endphp

<div @if($loadTrigger) x-init="new IntersectionObserver(([e]) => e.isIntersecting && $wire.loadMore()).observe($el)" @endif
     @click="window.location='{{ $detailUrl }}'"
     class="cursor-pointer bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-xl dark:hover:shadow-gold-900/30 transition-all duration-300 relative group flex flex-col">

    {{-- Overlay badge --}}
    @if($product->isSold() || $product->isReserved() || ($isAdmin && $product->estado === 'inactivo'))
        <div class="absolute inset-0 z-10 flex items-center justify-center pointer-events-none">
            @if($product->isSold())
                <span class="bg-red-600/90 dark:bg-red-700/90 text-white font-black uppercase tracking-widest rounded-lg shadow-2xl backdrop-blur-sm transform -rotate-12 border-2 border-white/20
                    {{ $isAdmin ? 'text-[10px] sm:text-xs px-4 py-1.5' : 'text-sm px-6 py-2' }}">Vendido</span>
            @elseif($product->isReserved())
                <span class="bg-amber-500/90 dark:bg-amber-600/90 text-white font-black uppercase tracking-widest rounded-lg shadow-2xl backdrop-blur-sm transform -rotate-12 border-2 border-white/20
                    {{ $isAdmin ? 'text-[10px] sm:text-xs px-4 py-1.5' : 'text-sm px-6 py-2' }}">Reservado</span>
            @elseif($isAdmin)
                <span class="bg-gray-800/90 dark:bg-gray-700/90 text-white text-[10px] sm:text-xs font-black uppercase tracking-widest px-4 py-1.5 rounded-lg shadow-2xl backdrop-blur-sm transform -rotate-12 border-2 border-white/20">Inactivo</span>
            @endif
        </div>
    @endif

    {{-- Image --}}
    <div class="h-48 overflow-hidden bg-gray-100 dark:bg-gray-700 {{ $dimmed ? 'opacity-60 grayscale-[0.5]' : '' }}">
        @if($product->images->isNotEmpty())
            <img src="{{ asset('storage/' . $product->images->first()->path) }}"
                 alt="{{ $product->nombre }}"
                 loading="lazy"
                 class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-400 dark:text-gray-500">Sin imagen</div>
        @endif
    </div>

    {{-- Content --}}
    <div class="p-5 flex flex-col flex-1">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-indigo-600 dark:text-indigo-400 truncate">
                {{ $product->category?->root->name }}
            </span>
            @if(!$isAdmin)
                <div @click.stop>
                    @livewire('shop.toggle-like', ['productId' => $product->id], key('store-'.$product->id))
                </div>
            @elseif($product->estado === 'activo')
                <span class="shrink-0 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 dark:bg-green-900/50 text-green-700 dark:text-green-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 dark:bg-green-400"></span>Activo
                </span>
            @elseif($product->isSold())
                <span class="shrink-0 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 dark:bg-red-900/50 text-red-700 dark:text-red-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 dark:bg-red-400"></span>Vendido
                </span>
            @elseif($product->isReserved())
                <span class="shrink-0 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 dark:bg-amber-900/50 text-amber-700 dark:text-amber-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 dark:bg-amber-400"></span>Reservado
                </span>
            @else
                <span class="shrink-0 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400 dark:bg-gray-500"></span>{{ ucfirst($product->estado) }}
                </span>
            @endif
        </div>

        <h3 class="text-xl font-bold text-gray-900 dark:text-white mt-1">{{ $product->nombre }}</h3>
        <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm line-clamp-2">{{ $product->descripcion }}</p>

        @if($product->user && $userUrl)
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                Por <a href="{{ $userUrl }}" @click.stop
                       class="font-medium text-gray-600 dark:text-gray-400 hover:text-gold-500 dark:hover:text-gold-400 transition">
                    {{ $product->user->name }}
                </a>
                @if($product->user->location)
                    <span class="inline-flex items-center gap-0.5 ml-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ $product->user->location->name }}
                    </span>
                @endif
            </p>
        @endif

        <div class="mt-auto pt-4">
            <span class="text-lg font-bold text-gray-800 dark:text-gray-200">{{ number_format($product->precio, 2, ',', '.') }} €</span>
        </div>
    </div>
</div>
