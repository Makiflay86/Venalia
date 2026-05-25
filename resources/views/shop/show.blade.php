{{-- Detalle de un producto: imágenes, descripción, precio y acciones --}}
<x-store-layout>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        {{-- Breadcrumb + volver --}}
        <div class="flex items-center justify-between mb-5 flex-wrap gap-2">
            <a href="{{ route('store.index') }}"
               onclick="if(window.history.length>1){window.history.back();return false;}"
               class="inline-flex items-center gap-1.5 text-sm text-gray-400 dark:text-gray-500 hover:text-gold-500 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Volver
            </a>
            <nav class="flex items-center gap-1.5 text-sm text-gray-400 dark:text-gray-500 flex-wrap">
                <a href="{{ route('store.index') }}" class="hover:text-gold-500 transition">Inicio</a>
                @if($product->category)
                    @foreach($product->category->ancestorChain as $ancestor)
                        <span class="text-gray-300 dark:text-gray-600">/</span>
                        <a href="{{ route('store.index', ['cats' => [$ancestor->id]]) }}"
                           class="hover:text-gold-500 transition">{{ $ancestor->name }}</a>
                    @endforeach
                @endif
                <span class="text-gray-300 dark:text-gray-600">/</span>
                <span class="text-gray-600 dark:text-gray-300 truncate max-w-[180px]">{{ $product->nombre }}</span>
            </nav>
        </div>

        {{-- Layout 2 columnas en md+ --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">

            {{-- Columna izquierda: galería --}}
            <div class="rounded-2xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 bg-white dark:bg-gray-800">
                <x-image-lightbox :images="$product->images->pluck('path')->all()" />
            </div>

            {{-- Columna derecha: info + acciones --}}
            <div class="flex flex-col gap-5" x-data="{ openDelete: false }">

                {{-- Cabecera: categoría, título, vendedor --}}
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            @if($product->category)
                                <span class="text-xs font-semibold uppercase tracking-wider text-gold-600 dark:text-gold-400">
                                    {{ $product->category->breadcrumb }}
                                </span>
                            @endif
                            <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white mt-1 leading-tight">
                                {{ $product->nombre }}
                            </h1>
                        </div>
                        @livewire('shop.toggle-like', ['productId' => $product->id], key('show-'.$product->id))
                    </div>

                    {{-- Precio --}}
                    <div class="mt-4 flex items-center gap-3 flex-wrap">
                        <span class="text-3xl font-extrabold text-gold-600 dark:text-gold-400">
                            {{ number_format($product->precio, 2, ',', '.') }} €
                        </span>
                        {{-- Badge de estado --}}
                        @if($product->isSold())
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400">
                                Vendido
                            </span>
                        @elseif($product->isReserved())
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400">
                                Reservado
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300">
                                Disponible
                            </span>
                        @endif
                    </div>

                    {{-- Vendedor --}}
                    @if($product->user)
                        <a href="{{ route('users.profile', $product->user) }}"
                           class="mt-4 flex items-center gap-3 group">
                            <div class="w-9 h-9 rounded-full bg-gold-100 dark:bg-gold-900/30 flex items-center justify-center shrink-0 text-gold-600 dark:text-gold-400 font-bold text-sm">
                                {{ strtoupper(substr($product->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 dark:text-gray-500">Vendedor</p>
                                <p class="text-sm font-semibold text-gray-700 dark:text-gray-200 group-hover:text-gold-500 dark:group-hover:text-gold-400 transition">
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
                </div>

                {{-- Acciones --}}
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                    @auth
                        @if(auth()->id() === $product->user_id)
                            {{-- Dueño --}}
                            <p class="text-xs font-bold uppercase tracking-widest text-gray-400 dark:text-gray-500 mb-3">Tu anuncio</p>
                            <div class="flex flex-col gap-2">
                                @unless($product->isSold())
                                    <a href="{{ route('publish.edit', $product) }}"
                                       class="w-full inline-flex items-center justify-center gap-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 px-5 py-3 rounded-xl transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Editar anuncio
                                    </a>
                                @endunless
                                @livewire('shop.manage-product-status', ['product' => $product])
                                <button @click="openDelete = true"
                                        class="w-full inline-flex items-center justify-center gap-2 text-sm font-semibold text-red-500 dark:text-red-400 bg-red-50 dark:bg-red-900/20 hover:bg-red-100 dark:hover:bg-red-900/40 px-5 py-3 rounded-xl transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Eliminar anuncio
                                </button>
                            </div>

                            <x-confirm-modal
                                title="¿Eliminar producto?"
                                :body="'Vas a eliminar <span class=\'font-semibold text-gray-700 dark:text-gray-200\'>' . $product->nombre . '</span>. Esta acción no se puede deshacer.'"
                                open="openDelete">
                                <x-slot name="icon">
                                    <div class="bg-red-100 dark:bg-red-900/50 rounded-full p-4">
                                        <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </div>
                                </x-slot>
                                <x-slot name="action">
                                    <form action="{{ route('publish.destroy', $product) }}" method="POST" class="flex-1">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="w-full px-4 py-2.5 rounded-lg bg-red-600 text-white hover:bg-red-700 font-medium transition shadow-md">
                                            Sí, eliminar
                                        </button>
                                    </form>
                                </x-slot>
                            </x-confirm-modal>

                        @else
                            {{-- Otros usuarios --}}
                            @if($product->isSold())
                                <div class="flex items-center gap-2 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 px-4 py-3 rounded-xl text-sm font-semibold">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Este producto ya ha sido vendido
                                </div>
                            @else
                                <a href="{{ route('chat.show', $product) }}"
                                   class="w-full inline-flex items-center justify-center gap-2 bg-gold-600 hover:bg-gold-700 text-white font-bold px-6 py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all text-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                    </svg>
                                    {{ $product->isReserved() ? 'Preguntar si sigue disponible' : 'Contactar con el vendedor' }}
                                </a>
                            @endif
                        @endif
                    @else
                        {{-- Visitante --}}
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Inicia sesión para contactar con el vendedor</p>
                        <div class="flex gap-3 flex-wrap">
                            <a href="{{ route('login') }}"
                               class="flex-1 inline-flex items-center justify-center bg-gold-600 hover:bg-gold-700 text-white font-bold px-5 py-3 rounded-xl shadow-md transition text-sm">
                                Iniciar sesión
                            </a>
                            <a href="{{ route('register') }}"
                               class="flex-1 inline-flex items-center justify-center border border-gold-400 dark:border-gold-600 text-gold-600 dark:text-gold-400 hover:bg-gold-50 dark:hover:bg-gold-900/20 font-semibold px-5 py-3 rounded-xl transition text-sm">
                                Registrarse
                            </a>
                        </div>
                    @endauth

                    <p class="mt-3 text-xs text-gray-400 dark:text-gray-500 text-center">
                        Publicado el {{ $product->created_at->format('d/m/Y') }}
                    </p>
                </div>

            </div>
        </div>

        {{-- Descripción (ancho completo debajo) --}}
        @if($product->descripcion)
            <div class="mt-6 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                <h2 class="text-xs font-bold uppercase tracking-widest text-gray-400 dark:text-gray-500 mb-3">Descripción</h2>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed whitespace-pre-line text-sm">{{ $product->descripcion }}</p>
            </div>
        @endif

    </div>
</x-store-layout>
