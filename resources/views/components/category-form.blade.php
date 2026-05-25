{{-- Formulario reutilizable para crear y editar categorías en el admin --}}
{{--
    Componente reutilizable para crear/editar categorias.

    Props:
      - $action         (string)        URL del form
      - $method         (string)        GET|POST|PUT|PATCH (default POST)
      - $category       (Category|null) modelo al editar, null al crear
      - $categoryOptions (array)        resultado de Category::flatOptions()
      - $submitLabel    (string)        texto del boton submit
      - $cancelUrl      (string)        URL del enlace cancelar
--}}

@props([
    'action',
    'method'          => 'POST',
    'category'        => null,
    'categoryOptions' => [],
    'submitLabel'     => 'Guardar categoria',
    'cancelUrl'       => '#',
])

@php
    $isEdit      = $category !== null;
    $realMethod  = strtoupper($method);
    $formMethod  = in_array($realMethod, ['GET','POST']) ? $realMethod : 'POST';
    $currentImage = $isEdit ? $category->image : null;
@endphp

<form action="{{ $action }}" method="{{ $formMethod }}" enctype="multipart/form-data"
      class="space-y-8">
    @csrf
    @if(!in_array($realMethod, ['GET','POST']))
        @method($realMethod)
    @endif

    {{-- Seccion: Informacion --}}
    <div>
        <h3 class="text-base font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            Informacion
        </h3>

        <div class="space-y-4">
            {{-- Nombre --}}
            <div>
                <x-input-label for="name" :value="__('Nombre de la categoria')" />
                <x-text-input id="name" name="name" type="text"
                              class="mt-1 block w-full"
                              :value="old('name', $isEdit ? $category->name : '')"
                              placeholder="Ej: Electronica" required autofocus />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            {{-- Categoria padre --}}
            <div>
                <x-input-label for="parent_id" :value="__('Categoria padre')" />
                <x-category-select
                    :options="$categoryOptions"
                    :selected="old('parent_id', $isEdit ? $category->parent_id : null)"
                    name="parent_id"
                    :has-error="$errors->has('parent_id')"
                />
                <x-input-error :messages="$errors->get('parent_id')" class="mt-2" />
            </div>
        </div>
    </div>

    {{-- Seccion: Imagen --}}
    <div>
        <h3 class="text-base font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            Imagen <span class="text-gray-400 font-normal text-sm">(opcional)</span>
        </h3>

        <div x-data="{
                preview: null,
                removed: false,
                handleFile(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.removed = false;
                    const reader = new FileReader();
                    reader.onload = e => this.preview = e.target.result;
                    reader.readAsDataURL(file);
                },
                clear(input) {
                    this.preview = null;
                    input.value = '';
                }
            }">

            {{-- Imagen actual (solo edicion) --}}
            @if($currentImage)
                <div x-show="!removed && !preview" class="mb-4 relative inline-block group">
                    <img src="{{ asset('storage/' . $currentImage) }}"
                         class="h-32 w-32 object-cover rounded-xl border border-gray-200 dark:border-gray-600 shadow-sm">
                    <button type="button" @click="removed = true"
                            class="absolute -top-2 -right-2 w-6 h-6 bg-red-600 text-white rounded-full text-xs flex items-center justify-center shadow opacity-0 group-hover:opacity-100 transition-opacity">
                        ✕
                    </button>
                </div>
                <input type="hidden" name="remove_image" :value="removed && !preview ? '1' : '0'">
            @endif

            {{-- Preview de imagen nueva --}}
            <div x-show="preview" class="mb-4 relative inline-block group">
                <img :src="preview" class="h-32 w-32 object-cover rounded-xl border border-gray-200 dark:border-gray-600 shadow-sm">
                <button type="button" @click="clear($refs.imgInput)"
                        class="absolute -top-2 -right-2 w-6 h-6 bg-red-600 text-white rounded-full text-xs flex items-center justify-center shadow opacity-0 group-hover:opacity-100 transition-opacity">
                    ✕
                </button>
            </div>

            <input x-ref="imgInput" type="file" name="image" accept="image/*"
                   @change="handleFile($event)" class="hidden">

            <button type="button" @click="$refs.imgInput.click()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700/50 text-sm font-medium text-gray-600 dark:text-gray-300 hover:border-gold-400 hover:text-gold-600 dark:hover:text-gold-400 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                {{ $currentImage ? 'Cambiar imagen' : 'Seleccionar imagen' }}
            </button>

            <x-input-error :messages="$errors->get('image')" class="mt-2" />
        </div>
    </div>

    {{-- Acciones --}}
    <div class="flex items-center gap-4 pt-4 border-t border-gray-100 dark:border-gray-700">
        <button type="submit"
                class="bg-gold-600 text-white px-6 py-2.5 rounded-xl font-medium hover:bg-gold-700 transition shadow-md hover:shadow-lg">
            {{ $submitLabel }}
        </button>
        <a href="{{ $cancelUrl }}"
           class="text-gray-600 dark:text-gray-400 hover:text-red-500 dark:hover:text-red-400 font-medium transition"
           wire:navigate.hover>
            Cancelar
        </a>
    </div>
</form>
