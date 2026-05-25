{{-- Selector visual de categorías con árbol desplegable y buscador --}}
{{--
    Componente: <x-category-select :options="$categoryOptions" :selected="old('category_id')" />

    Selector visual de categorias con arbol desplegable y buscador.
    Usa Alpine.js.

    Props:
      - $options   (array)    lista plana de flatOptions() (id, parent_id, name, depth, label)
      - $selected  (int|null) ID de la categoria seleccionada
      - $name      (string)   nombre del campo del form (default: category_id)
      - $hasError  (bool)     si hay error de validacion
--}}

@props([
    'options'  => [],
    'selected' => null,
    'name'     => 'category_id',
    'hasError' => false,
])

@php
    $roots = [];
    $childMap = [];
    $nameMap = [];
    $breadcrumbMap = [];
    $parentMap = [];

    foreach ($options as $opt) {
        $nameMap[$opt['id']] = $opt['name'];
        $parentMap[$opt['id']] = $opt['parent_id'] ?? null;

        if (empty($opt['parent_id'])) {
            $roots[] = $opt;
        } else {
            $childMap[$opt['parent_id']][] = $opt;
        }
    }

    foreach ($options as $opt) {
        $parts = [$opt['name']];
        $pid = $parentMap[$opt['id']];
        while ($pid !== null && isset($nameMap[$pid])) {
            array_unshift($parts, $nameMap[$pid]);
            $pid = $parentMap[$pid] ?? null;
        }
        $breadcrumbMap[$opt['id']] = implode(' > ', $parts);
    }

    $selectedName = $selected ? ($breadcrumbMap[(int)$selected] ?? null) : null;

    // Array JSON seguro con id => breadcrumb para usar desde JS
    $jsBreadcrumbs = [];
    foreach ($breadcrumbMap as $id => $bc) {
        $jsBreadcrumbs[$id] = $bc;
    }
@endphp

<div x-data="{
        open: false,
        search: '',
        selected: @js((int)$selected ?: null),
        selectedName: @js($selectedName),
        breadcrumbs: @js($jsBreadcrumbs),
        expanded: {},
        toggle(id) { this.expanded[id] = !this.expanded[id] },
        isExpanded(id) { return this.expanded[id] === true },
        select(id) {
            this.selected = id;
            this.selectedName = this.breadcrumbs[id] || '';
            this.open = false;
            this.search = '';
        },
        matchesSearch(id) {
            if (!this.search) return true;
            const bc = this.breadcrumbs[id] || '';
            return bc.toLowerCase().includes(this.search.toLowerCase());
        }
     }"
     @click.outside="open = false; search = ''"
     @keydown.escape.window="open = false; search = ''"
     class="relative field-group">

    {{-- Input hidden para el form --}}
    <input type="hidden" name="{{ $name }}" :value="selected">

    {{-- Boton trigger --}}
    <button type="button"
            @click="open = !open"
            id="{{ $name }}"
            @class([
                'w-full flex items-center justify-between rounded-xl border bg-gray-50 dark:bg-gray-700 px-4 py-2.5 text-sm text-left transition focus:outline-none focus:ring-2 focus:ring-gold-400 focus:border-transparent',
                'border-red-500' => $hasError,
                'border-gray-300 dark:border-gray-600' => !$hasError,
            ])>
        <span x-text="selectedName || 'Selecciona una categoria'"
              :class="selectedName ? 'text-gray-900 dark:text-white' : 'text-gray-400 dark:text-gray-500'">
        </span>
        <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
             :class="open ? 'rotate-180' : ''"
             fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    {{-- Dropdown --}}
    <div x-show="open"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1"
         class="absolute z-50 mt-1.5 w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-xl shadow-lg overflow-hidden"
         style="display: none">

        {{-- Buscador --}}
        <div class="p-2 border-b border-gray-100 dark:border-gray-700">
            <div class="relative">
                <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" x-model="search"
                       placeholder="Buscar categoria..."
                       @click.stop
                       class="w-full pl-9 pr-3 py-2 text-sm bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-gold-400">
            </div>
        </div>

        {{-- Lista de categorias --}}
        <div class="max-h-64 overflow-y-auto p-1.5">

            {{-- Vista con busqueda activa: lista plana filtrada --}}
            <template x-if="search.length > 0">
                <div>
                    @foreach($options as $opt)
                        <button type="button"
                                x-show="matchesSearch({{ $opt['id'] }})"
                                @click="select({{ $opt['id'] }})"
                                class="w-full text-left px-3 py-2 rounded-lg text-sm transition hover:bg-gold-50 dark:hover:bg-gold-900/20 flex items-center justify-between"
                                :class="selected === {{ $opt['id'] }} ? 'bg-gold-50 dark:bg-gold-900/20 text-gold-600 dark:text-gold-400 font-medium' : 'text-gray-700 dark:text-gray-300'">
                            <span class="truncate" x-text="breadcrumbs[{{ $opt['id'] }}]"></span>
                            <svg x-show="selected === {{ $opt['id'] }}" class="w-4 h-4 text-gold-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                    @endforeach
                </div>
            </template>

            {{-- Vista arbol (sin busqueda) --}}
            <template x-if="search.length === 0">
                <div class="space-y-0.5">
                    @foreach($roots as $root)
                        @include('components.category-select-item', ['cat' => $root, 'childMap' => $childMap, 'depth' => 0])
                    @endforeach
                </div>
            </template>

        </div>
    </div>
</div>
