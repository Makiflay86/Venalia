{{-- Admin: detalle completo de un producto --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3 min-w-0">
            <a href="{{ route('products.index') }}"
               wire:navigate
               class="shrink-0 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight truncate">
                {{ $product->nombre }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-100 dark:bg-gray-900 min-h-screen transition-colors duration-300">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ open: false }">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">

                {{-- Columna izquierda: galería --}}
                <div class="rounded-2xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 bg-white dark:bg-gray-800">
                    <x-image-lightbox :images="$product->images->pluck('path')->all()" :lazy="false" />
                </div>

                {{-- Columna derecha: info + acciones --}}
                <div class="flex flex-col gap-5">

                    {{-- Info principal --}}
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                        @if($product->category)
                            <span class="text-xs font-semibold uppercase tracking-wider text-gold-600 dark:text-gold-400">
                                {{ $product->category->breadcrumb }}
                            </span>
                        @endif
                        <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white mt-1 leading-tight">
                            {{ $product->nombre }}
                        </h1>

                        {{-- Precio + estado --}}
                        <div class="mt-4 flex items-center gap-3 flex-wrap">
                            <span class="text-3xl font-extrabold text-gold-600 dark:text-gold-400">
                                {{ number_format($product->precio, 2, ',', '.') }} €
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                {{ $product->isSold()
                                    ? 'bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400'
                                    : ($product->isReserved()
                                        ? 'bg-amber-100 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400'
                                        : ($product->estado === 'activo'
                                            ? 'bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300'
                                            : 'bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400')) }}">
                                {{ ucfirst($product->estado) }}
                            </span>
                        </div>

                        {{-- Vendedor --}}
                        @if($product->user)
                            <a href="{{ route('admin.users.show', $product->user) }}"
                               wire:navigate.hover
                               class="mt-4 flex items-center gap-3 group">
                                <div class="w-9 h-9 rounded-full bg-gold-100 dark:bg-gold-900/30 flex items-center justify-center shrink-0 text-gold-600 dark:text-gold-400 font-bold text-sm">
                                    {{ strtoupper(substr($product->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 dark:text-gray-500">Vendedor</p>
                                    <p class="text-sm font-semibold text-gray-700 dark:text-gray-200 group-hover:text-gold-500 transition">
                                        {{ $product->user->name }}
                                    </p>
                                    @if($product->user->location)
                                        <p class="text-xs text-gray-400 dark:text-gray-500 flex items-center gap-1 mt-0.5">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            {{ $product->user->location->name }}
                                        </p>
                                    @endif
                                </div>
                            </a>
                        @endif

                        <p class="mt-4 text-xs text-gray-400 dark:text-gray-500">
                            Publicado el {{ $product->created_at->format('d/m/Y') }}
                        </p>
                    </div>

                    {{-- Acciones admin --}}
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 dark:text-gray-500 mb-3">Acciones</p>
                        <div class="flex flex-col gap-2">
                            <a href="{{ route('products.edit', $product) }}"
                               wire:navigate.hover
                               class="w-full inline-flex items-center justify-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 px-5 py-3 rounded-xl transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Editar producto
                            </a>
                            <button @click="open = true"
                                    class="w-full inline-flex items-center justify-center gap-2 text-sm font-semibold text-red-500 dark:text-red-400 bg-red-50 dark:bg-red-900/20 hover:bg-red-100 dark:hover:bg-red-900/40 px-5 py-3 rounded-xl transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Eliminar producto
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Descripción --}}
            @if($product->descripcion)
                <div class="mt-6 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h2 class="text-xs font-bold uppercase tracking-widest text-gray-400 dark:text-gray-500 mb-3">Descripción</h2>
                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed whitespace-pre-line text-sm">{{ $product->descripcion }}</p>
                </div>
            @endif

            {{-- Modal eliminar --}}
            <x-confirm-modal
                title="¿Eliminar producto?"
                :body="'Vas a eliminar <span class=\'font-semibold text-gray-700 dark:text-gray-200\'>«' . $product->nombre . '»</span> y todas sus imágenes. Esta acción no se puede deshacer.'">
                <x-slot name="icon">
                    <div class="bg-red-100 dark:bg-red-900/50 rounded-full p-4">
                        <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </div>
                </x-slot>
                <x-slot name="action">
                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="flex-1">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="w-full px-4 py-2.5 rounded-lg bg-red-600 text-white hover:bg-red-700 font-medium transition shadow-md">
                            Sí, eliminar
                        </button>
                    </form>
                </x-slot>
            </x-confirm-modal>

        </div>
    </div>
</x-app-layout>
