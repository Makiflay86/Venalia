{{-- Formulario para editar un producto existente del usuario --}}
<x-store-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="mb-6">
            <a href="{{ route('store.show', $product) }}"
               onclick="if(window.history.length>1){window.history.back();return false;}"
               class="text-sm text-gold-600 dark:text-gold-400 hover:text-gold-700 dark:hover:text-gold-300 font-medium">
                ← Volver al producto
            </a>
            <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white mt-3">Editar producto</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Modifica los datos de tu publicacion.</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
            <x-product-form
                :action="route('publish.update', $product)"
                method="PUT"
                :product="$product"
                :category-options="$categoryOptions"
                submit-label="Guardar cambios"
                :cancel-url="route('store.show', $product)"
            />
        </div>

    </div>

    @vite(['resources/js/auth.js', 'resources/js/admin-products.js'])
</x-store-layout>
