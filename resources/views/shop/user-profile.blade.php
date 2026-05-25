{{-- Perfil público de un vendedor con sus productos activos --}}
<x-store-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        {{-- Navegación --}}
        <a href="{{ route('store.index') }}"
           onclick="if(window.history.length>1){window.history.back();return false;}"
           class="inline-flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400 hover:text-gold-500 dark:hover:text-gold-400 transition mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Volver
        </a>

        {{-- Cabecera del perfil --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 flex flex-col sm:flex-row sm:items-center gap-4">

            {{-- Avatar + info --}}
            <div class="flex items-center gap-4 min-w-0 flex-1">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}"
                         class="w-20 h-20 rounded-full object-cover shrink-0">
                @else
                    <div class="w-20 h-20 rounded-full bg-gold-500 flex items-center justify-center text-white text-3xl font-bold shrink-0">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div class="min-w-0">
                    <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white leading-tight">{{ $user->name }}</h1>
                    @if($user->location)
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-1 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $user->location->name }}
                        </p>
                    @endif
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Miembro desde {{ $user->created_at->format('d/m/Y') }}</p>
                </div>
            </div>

            {{-- Stats + acciones --}}
            <div class="flex items-center gap-4 flex-wrap">
                <div class="text-center shrink-0">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $products->count() }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Productos en venta</p>
                </div>

                <x-user-rating :user="$user" class="ml-1" />

                @auth
                    @if(auth()->id() === $user->id)
                        <a href="{{ route('profile.store') }}"
                           class="inline-flex items-center gap-1.5 bg-gold-500 hover:bg-gold-600 text-white font-semibold px-4 py-2.5 rounded-full text-sm transition shadow-sm shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828A2 2 0 019 17H7v-2a2 2 0 01.586-1.414z"/>
                            </svg>
                            Editar perfil
                        </a>
                    @endif
                @endauth
            </div>
        </div>

        {{-- Productos del usuario --}}
        @if($products->isNotEmpty())
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                <h2 class="text-base font-semibold text-gray-900 dark:text-white mb-5">
                    Productos en venta
                    <span class="ml-2 text-xs font-normal text-gray-400 dark:text-gray-500">({{ $products->count() }})</span>
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        <div @click="window.location='{{ route('store.show', $product) }}'"
                             class="cursor-pointer bg-gray-50 dark:bg-gray-700 rounded-2xl border border-gray-100 dark:border-gray-600 overflow-hidden hover:shadow-lg transition-all duration-300 group relative flex flex-col">

                            {{-- Badge estado --}}
                            @if($product->isReserved())
                                <div class="absolute top-3 left-3 z-10 bg-amber-500 text-white text-[10px] font-bold uppercase px-2 py-0.5 rounded shadow-sm">
                                    Reservado
                                </div>
                            @endif

                            <div class="h-48 overflow-hidden bg-gray-100 dark:bg-gray-600 {{ $product->isReserved() ? 'opacity-50' : '' }}">
                                @if($product->images->isNotEmpty())
                                    <img src="{{ asset('storage/' . $product->images->first()->path) }}"
                                         alt="{{ $product->nombre }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-300 dark:text-gray-500">
                                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="p-4 flex flex-col flex-1">
                                <h3 class="font-bold text-gray-900 dark:text-white truncate">{{ $product->nombre }}</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1 line-clamp-2">{{ $product->descripcion }}</p>
                                <div class="mt-3 flex-1 flex items-end">
                                    <span class="font-bold text-gray-800 dark:text-gray-200 px-3 py-2">{{ number_format($product->precio, 2, ',', '.') }} €</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-8 text-center">
                <p class="text-gray-400 dark:text-gray-500 text-sm">Este usuario no tiene productos en venta actualmente.</p>
            </div>
        @endif

    </div>
</x-store-layout>
