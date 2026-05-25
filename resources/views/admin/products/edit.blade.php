{{-- Admin: formulario para editar un producto existente --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Editar producto
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 dark:bg-gray-900 min-h-screen transition-colors duration-300">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <a href="{{ route('products.show', $product) }}"
               class="inline-block text-gold-600 dark:text-gold-400 hover:text-gold-700 dark:hover:text-gold-300 font-medium text-sm mb-6 ps-4"
               wire:navigate.hover>
                ← Volver al detalle
            </a>

            <div class="bg-white dark:bg-gray-800 p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                <x-product-form
                    :action="route('products.update', $product)"
                    method="PUT"
                    :product="$product"
                    :category-options="$categoryOptions"
                    :users="$users"
                    submit-label="Guardar cambios"
                    :cancel-url="route('products.show', $product)"
                />
            </div>
        </div>
    </div>

    @vite(['resources/js/auth.js', 'resources/js/admin-products.js'])
</x-app-layout>
