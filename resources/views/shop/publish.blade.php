{{-- Formulario para publicar un nuevo producto en la tienda --}}
<x-store-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="mb-6">
            <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">Publicar producto</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Rellena los datos y sube fotos para publicar tu producto.</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
            <x-product-form
                :action="route('publish.store')"
                :category-options="$categoryOptions"
                submit-label="Publicar producto"
                :cancel-url="route('store.index')"
            />
        </div>

    </div>

    @vite(['resources/js/auth.js', 'resources/js/admin-products.js'])
</x-store-layout>
