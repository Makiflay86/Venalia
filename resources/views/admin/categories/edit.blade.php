{{-- Admin: formulario para editar una categoría existente --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Editar categoria
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 dark:bg-gray-900 min-h-screen transition-colors duration-300">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                <x-category-form
                    :action="route('categories.update', $category)"
                    method="PUT"
                    :category="$category"
                    :category-options="$categoryOptions"
                    submit-label="Guardar cambios"
                    :cancel-url="route('categories.show', $category)"
                />
            </div>
        </div>
    </div>
</x-app-layout>
