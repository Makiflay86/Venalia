{{-- Contenido principal del dashboard: stats, ubicaciones y productos recientes (poll cada 5s) --}}
<div wire:poll.5000ms>

    <div class="py-8 bg-gray-100 dark:bg-gray-900 min-h-screen transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- ── Welcome banner ── --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 transition-colors duration-300">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
                        ¡Bienvenido, <span class="text-gold-600 dark:text-gold-400">{{ Auth::user()->name }}</span>!
                    </h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Hoy es <strong>{{ now()->translatedFormat('l, d \d\e F \d\e Y') }}</strong>
                    </p>
                </div>
                {{-- La hora se actualiza en cada poll --}}
                <span class="text-xs bg-gold-100 dark:bg-gold-900/30 text-gold-700 dark:text-gold-300 px-3 py-1 rounded-full font-medium self-start sm:self-center">
                    {{ now()->format('H:i') }} hrs
                </span>
            </div>

            {{-- ── Daily message ── --}}
            @if($message)
            <div class="bg-gold-50 dark:bg-gold-900/20 border border-gold-200 dark:border-gold-700/50 shadow-sm sm:rounded-xl p-5 flex items-start gap-3 transition-colors duration-300">
                <svg class="w-5 h-5 text-gold-500 dark:text-gold-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                </svg>
                <p class="text-gold-800 dark:text-gold-200 text-sm font-medium">{{ $message }}</p>
            </div>
            @endif

            {{-- ── Stats cards ── --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">

                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-4 flex flex-col items-center text-center gap-2 transition-colors duration-300 border border-transparent hover:border-gold-200 dark:hover:border-gold-700">
                    <div class="bg-gold-100 dark:bg-gold-900/30 rounded-lg p-2">
                        <svg class="w-5 h-5 text-gold-600 dark:text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wider font-bold">Total</p>
                        <p class="text-xl font-black text-gray-800 dark:text-white">{{ $totalProducts }}</p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-4 flex flex-col items-center text-center gap-2 transition-colors duration-300 border border-transparent hover:border-green-200 dark:hover:border-green-800">
                    <div class="bg-green-100 dark:bg-green-900/50 rounded-lg p-2">
                        <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wider font-bold">Activos</p>
                        <p class="text-xl font-black text-gray-800 dark:text-white">{{ $activeProducts }}</p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-4 flex flex-col items-center text-center gap-2 transition-colors duration-300 border border-transparent hover:border-amber-200 dark:hover:border-amber-800">
                    <div class="bg-amber-100 dark:bg-amber-900/50 rounded-lg p-2">
                        <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wider font-bold">Reservados</p>
                        <p class="text-xl font-black text-gray-800 dark:text-white">{{ $reservedProducts }}</p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-4 flex flex-col items-center text-center gap-2 transition-colors duration-300 border border-transparent hover:border-red-200 dark:hover:border-red-800">
                    <div class="bg-red-100 dark:bg-red-900/50 rounded-lg p-2">
                        <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wider font-bold">Vendidos</p>
                        <p class="text-xl font-black text-gray-800 dark:text-white">{{ $soldProducts }}</p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-4 flex flex-col items-center text-center gap-2 transition-colors duration-300 border border-transparent hover:border-gray-200 dark:hover:border-gray-700">
                    <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-2">
                        <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wider font-bold">Inactivos</p>
                        <p class="text-xl font-black text-gray-800 dark:text-white">{{ $inactiveProducts }}</p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-4 flex flex-col items-center text-center gap-2 transition-colors duration-300 border border-transparent hover:border-yellow-200 dark:hover:border-yellow-800">
                    <div class="bg-yellow-100 dark:bg-yellow-900/50 rounded-lg p-2">
                        <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wider font-bold">Categorías</p>
                        <p class="text-xl font-black text-gray-800 dark:text-white">{{ $categoriesCount }}</p>
                    </div>
                </div>

            </div>

            {{-- ── Users by location ── --}}
            @if($usersByLocation->isNotEmpty())
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-6 transition-colors duration-300">
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4 uppercase tracking-wide flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Usuarios por ubicación
                </h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                    @foreach($usersByLocation as $location)
                        <div class="flex items-center gap-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl px-4 py-3 border border-gray-100 dark:border-gray-600">
                            <span class="text-xl font-black text-gold-600 dark:text-gold-400">{{ $location->users_count }}</span>
                            <span class="text-sm text-gray-700 dark:text-gray-300 font-medium truncate">{{ $location->name }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- ── Recent products table ── --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl overflow-hidden transition-colors duration-300">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wide">
                        Productos recientes
                    </h3>
                    <a href="{{ route('products.index') }}"
                       class="text-xs text-gold-600 dark:text-gold-400 hover:underline font-medium">
                        Ver todos →
                    </a>
                </div>

                @if($recentProducts->isEmpty())
                    <div class="p-8 text-center text-gray-400 dark:text-gray-500 text-sm">
                        No hay productos registrados aún.
                    </div>
                @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-700/50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Nombre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Categoría</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Precio</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Creado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach($recentProducts as $product)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                                <td class="px-6 py-4 font-medium text-gray-800 dark:text-white whitespace-nowrap">
                                    <a href="{{ route('products.show', $product) }}" class="hover:text-gold-600 dark:hover:text-gold-400">
                                        {{ $product->nombre }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-400 whitespace-nowrap text-xs">
                                    {{ $product->category?->root->name ?? '—' }}
                                </td>
                                <td class="px-6 py-4 text-gray-800 dark:text-gray-200 whitespace-nowrap font-bold">
                                    {{ number_format($product->precio, 2, ',', '.') }}€
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($product->isSold())
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-red-100 dark:bg-red-900/40 text-red-700 dark:text-red-400">
                                            Vendido
                                        </span>
                                    @elseif($product->isReserved())
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-400">
                                            Reservado
                                        </span>
                                    @elseif($product->estado === 'activo')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-400">
                                            Activo
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-400">
                                            {{ ucfirst($product->estado) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-500 dark:text-gray-500 whitespace-nowrap text-xs">
                                    {{ $product->created_at->format('d/m/Y') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>

        </div>
    </div>

</div>
