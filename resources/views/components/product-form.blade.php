{{-- Formulario reutilizable para crear y editar productos --}}
{{--
    Componente reutilizable: <x-product-form />

    Props:
      - $action        (string)     URL del formulario
      - $method        (string)     'POST' o 'PUT'         — default 'POST'
      - $product       (Product?)   null = crear, object = editar
      - $categoryOptions (array)    lista plana de categorias
      - $users         (Collection?) null = tienda, collection = admin
      - $submitLabel   (string)     texto del boton
      - $cancelUrl     (string)     URL del boton cancelar
--}}

@props([
    'action',
    'method'          => 'POST',
    'product'         => null,
    'categoryOptions' => [],
    'users'           => null,
    'submitLabel'     => 'Publicar producto',
    'cancelUrl'       => '/',
])

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="space-y-8">
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif

    {{-- ============================================================= --}}
    {{-- SECCION 1 — Imagenes                                          --}}
    {{-- ============================================================= --}}
    <div>
        <h3 class="flex items-center gap-2 text-base font-semibold text-gray-800 dark:text-white mb-3">
            <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            Fotos del producto
        </h3>

        {{-- Imagenes actuales (solo en edicion) --}}
        @if($product && $product->images->isNotEmpty())
            <div x-data="{ toDelete: [] }" class="mb-4">
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Haz clic en la X para eliminar una foto.</p>
                <div class="flex gap-3 flex-wrap">
                    @foreach($product->images as $image)
                        <div x-data="{ id: {{ $image->id }} }" class="relative group"
                             x-show="!toDelete.includes(id)">
                            <img src="{{ asset('storage/' . $image->path) }}"
                                 class="h-28 w-28 object-cover rounded-xl border-2 border-gray-200 dark:border-gray-600 shadow-sm">
                            <button type="button"
                                    @click="toDelete.push(id)"
                                    class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 hover:bg-red-600 text-white rounded-full text-xs flex items-center justify-center shadow opacity-0 group-hover:opacity-100 transition-opacity">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <template x-if="toDelete.includes({{ $image->id }})">
                            <input type="hidden" name="delete_images[]" value="{{ $image->id }}">
                        </template>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Subir imagenes nuevas (drag & drop + click) --}}
        <div x-data="{
                previews: [],
                accum: new DataTransfer(),
                dragging: false,
                addFiles(files) {
                    Array.from(files).forEach(file => {
                        if (!file.type.startsWith('image/')) return;
                        this.accum.items.add(file);
                        const reader = new FileReader();
                        reader.onload = e => this.previews.push(e.target.result);
                        reader.readAsDataURL(file);
                    });
                    this.$refs.fileInput.files = this.accum.files;
                },
                remove(index) {
                    this.previews.splice(index, 1);
                    const newDt = new DataTransfer();
                    Array.from(this.accum.files)
                        .filter((_, i) => i !== index)
                        .forEach(f => newDt.items.add(f));
                    this.accum = newDt;
                    this.$refs.fileInput.files = this.accum.files;
                }
            }">

            <input x-ref="fileInput" type="file" name="images[]" multiple accept="image/*"
                   @change="addFiles($event.target.files)"
                   class="hidden">

            {{-- Zona de drop --}}
            <div @click="$refs.fileInput.click()"
                 @dragover.prevent="dragging = true"
                 @dragleave.prevent="dragging = false"
                 @drop.prevent="dragging = false; addFiles($event.dataTransfer.files)"
                 :class="dragging ? 'border-gold-400 bg-gold-50 dark:bg-gold-900/20' : 'border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700/50'"
                 class="relative cursor-pointer rounded-2xl border-2 border-dashed p-8 text-center transition hover:border-gold-400 hover:bg-gold-50 dark:hover:bg-gold-900/20">
                <div class="flex flex-col items-center gap-2">
                    <svg class="w-10 h-10 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M12 16v-8m0 0l-3 3m3-3l3 3M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14"/>
                    </svg>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300">
                        Arrastra tus fotos aqui o <span class="text-gold-500 underline">selecciona archivos</span>
                    </p>
                    <p class="text-xs text-gray-400 dark:text-gray-500">JPEG o PNG, max. 2 MB por imagen</p>
                </div>
            </div>

            {{-- Preview de nuevas imagenes --}}
            <div x-show="previews.length > 0" x-transition class="mt-4 flex flex-wrap gap-3">
                <template x-for="(src, index) in previews" :key="index">
                    <div class="relative group">
                        <img :src="src" class="h-28 w-28 object-cover rounded-xl border-2 border-gold-300 dark:border-gold-600 shadow-sm">
                        <button type="button" @click="remove(index)"
                                class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 hover:bg-red-600 text-white rounded-full text-xs flex items-center justify-center shadow opacity-0 group-hover:opacity-100 transition-opacity">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </template>
            </div>
        </div>

        @error('images.*')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    {{-- ============================================================= --}}
    {{-- SECCION 2 — Informacion basica                                --}}
    {{-- ============================================================= --}}
    <div>
        <h3 class="flex items-center gap-2 text-base font-semibold text-gray-800 dark:text-white mb-3">
            <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Informacion del producto
        </h3>

        <div class="space-y-5">
            {{-- Nombre --}}
            <div class="field-group">
                <label for="nombre" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Nombre <span class="asterisk text-gray-400">*</span>
                </label>
                <input id="nombre" type="text" name="nombre"
                       value="{{ old('nombre', $product?->nombre) }}"
                       placeholder="Ej: iPhone 14 Pro 256GB"
                       @class([
                           'w-full rounded-xl border bg-gray-50 dark:bg-gray-700 px-4 py-2.5 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-gold-400 focus:border-transparent transition',
                           'border-red-500' => $errors->has('nombre'),
                           'border-gray-300 dark:border-gray-600' => !$errors->has('nombre'),
                       ])>
                @error('nombre')
                    <p class="field-error text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Descripcion --}}
            <div class="field-group">
                <label for="descripcion" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Descripcion <span class="asterisk text-gray-400">*</span>
                </label>
                <textarea id="descripcion" name="descripcion" rows="4"
                          placeholder="Describe el estado, detalles, lo que incluye..."
                          @class([
                              'w-full rounded-xl border bg-gray-50 dark:bg-gray-700 px-4 py-2.5 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-gold-400 focus:border-transparent transition',
                              'border-red-500' => $errors->has('descripcion'),
                              'border-gray-300 dark:border-gray-600' => !$errors->has('descripcion'),
                          ])>{{ old('descripcion', $product?->descripcion) }}</textarea>
                @error('descripcion')
                    <p class="field-error text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    {{-- ============================================================= --}}
    {{-- SECCION 3 — Precio y categoria                                --}}
    {{-- ============================================================= --}}
    <div>
        <h3 class="flex items-center gap-2 text-base font-semibold text-gray-800 dark:text-white mb-3">
            <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            Detalles
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            {{-- Precio --}}
            <div class="field-group">
                <label for="precio" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Precio <span class="asterisk text-gray-400">*</span>
                </label>
                <div class="relative">
                    <input id="precio" type="number" step="0.01" min="0" name="precio"
                           value="{{ old('precio', $product?->precio) }}"
                           placeholder="0,00"
                           @class([
                               'w-full rounded-xl border bg-gray-50 dark:bg-gray-700 px-4 py-2.5 pr-10 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-gold-400 focus:border-transparent transition',
                               'border-red-500' => $errors->has('precio'),
                               'border-gray-300 dark:border-gray-600' => !$errors->has('precio'),
                           ])>
                    <span class="absolute right-3 top-2.5 text-sm font-medium text-gray-400 dark:text-gray-500">EUR</span>
                </div>
                @error('precio')
                    <p class="field-error text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Categoria --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Categoria <span class="asterisk text-gray-400">*</span>
                </label>
                <x-category-select
                    :options="$categoryOptions"
                    :selected="old('category_id', $product?->category_id)"
                    :has-error="$errors->has('category_id')"
                />
                @error('category_id')
                    <p class="field-error text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    {{-- ============================================================= --}}
    {{-- SECCION 4 — Campos solo admin (propietario, estado)           --}}
    {{-- ============================================================= --}}
    @if($users)
        <div>
            <h3 class="flex items-center gap-2 text-base font-semibold text-gray-800 dark:text-white mb-3">
                <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Administracion
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                {{-- Propietario --}}
                <div class="field-group">
                    <label for="user_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Propietario</label>
                    <select id="user_id" name="user_id"
                            @class([
                                'w-full rounded-xl border bg-gray-50 dark:bg-gray-700 px-4 py-2.5 text-sm text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-gold-400 focus:border-transparent transition',
                                'border-red-500' => $errors->has('user_id'),
                                'border-gray-300 dark:border-gray-600' => !$errors->has('user_id'),
                            ])>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}"
                                {{ old('user_id', $product?->user_id ?? Auth::id()) == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <p class="field-error text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Estado (solo en edicion admin) --}}
                @if($product)
                    <div class="field-group">
                        <label for="estado" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Estado</label>
                        <select id="estado" name="estado"
                                class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 px-4 py-2.5 text-sm text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-gold-400 focus:border-transparent transition">
                            <option value="activo"    {{ old('estado', $product->estado) === 'activo'    ? 'selected' : '' }}>Activo</option>
                            <option value="reservado" {{ old('estado', $product->estado) === 'reservado' ? 'selected' : '' }}>Reservado</option>
                            <option value="vendido"   {{ old('estado', $product->estado) === 'vendido'   ? 'selected' : '' }}>Vendido</option>
                            <option value="inactivo"  {{ old('estado', $product->estado) === 'inactivo'  ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- ============================================================= --}}
    {{-- BOTONES                                                       --}}
    {{-- ============================================================= --}}
    <div class="flex items-center gap-4 pt-4 border-t border-gray-100 dark:border-gray-700">
        <button type="submit"
                class="bg-gold-500 hover:bg-gold-600 text-white font-semibold px-8 py-2.5 rounded-full text-sm transition shadow-sm hover:shadow-md">
            {{ $submitLabel }}
        </button>
        <a href="{{ $cancelUrl }}"
           onclick="if(window.history.length>1){window.history.back();return false;}"
           class="text-sm text-gray-500 dark:text-gray-400 hover:text-red-500 dark:hover:text-red-400 transition">
            Cancelar
        </a>
    </div>
</form>
