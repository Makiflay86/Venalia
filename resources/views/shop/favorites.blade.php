{{-- Listado de productos marcados como favoritos por el usuario --}}
<x-store-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="flex items-center gap-3 mb-8">
            <div class="bg-red-100 dark:bg-red-900/30 rounded-full p-2.5">
                <svg class="w-5 h-5 text-red-500 dark:text-red-400" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">Mis favoritos</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $products->count() }} {{ $products->count() === 1 ? 'producto guardado' : 'productos guardados' }}</p>
            </div>
        </div>

        @if($products->isEmpty())
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-16 text-center">
                <div class="flex justify-center mb-6">
                    <div class="bg-red-50 dark:bg-red-900/20 rounded-full p-6">
                        <svg class="w-12 h-12 text-red-300 dark:text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">Aún no tienes favoritos</h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm mb-8">
                    Pulsa el corazón en cualquier producto para guardarlo aquí.
                </p>
                <a href="{{ route('store.index') }}"
                   class="inline-flex items-center gap-2 bg-gold-500 hover:bg-gold-600 text-gray-900 dark:text-white font-semibold px-8 py-3 rounded-full shadow-md hover:shadow-lg transition-all">
                    Explorar productos
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($products as $product)
                    <x-product-card
                        :product="$product"
                        :detail-url="route('store.show', $product)"
                        :user-url="$product->user ? route('users.profile', $product->user) : null" />
                @endforeach
            </div>
        @endif

    </div>
</x-store-layout>
