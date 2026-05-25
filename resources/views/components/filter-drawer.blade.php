{{-- Cajón lateral de filtros para la búsqueda de productos (categoría, precio, orden) --}}
@props([
    'total',
    'categorias',
    'orden',
    'precioMin',
    'precioMax',
    'categoryOpciones',
    'activeCount',
    'mobileOffset' => false,
])

{{-- Backdrop --}}
<div x-show="filtersOpen"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="filtersOpen = false"
     class="fixed inset-0 bg-black/40 z-40"
     style="display:none"></div>

{{-- Drawer --}}
<div x-show="filtersOpen"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="translate-x-full"
     x-transition:enter-end="translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="translate-x-0"
     x-transition:leave-end="translate-x-full"
     class="fixed right-0 top-0 {{ $mobileOffset ? 'bottom-16 sm:bottom-0' : 'h-full' }} w-80 max-w-full bg-white dark:bg-gray-900 z-50 shadow-2xl flex flex-col"
     style="display:none">

    {{-- Cabecera --}}
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 dark:border-gray-700 shrink-0">
        <h3 class="font-bold text-gray-900 dark:text-white">Filtros</h3>
        <button @click="filtersOpen = false"
                class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Contenido scrollable --}}
    <div class="flex-1 overflow-y-auto px-5 py-5 space-y-7">

        {{-- Ordenar --}}
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500 mb-3">Ordenar por</p>
            <div class="flex flex-col gap-2">
                @foreach(['' => 'Más recientes', 'precio_asc' => 'Precio: menor a mayor', 'precio_desc' => 'Precio: mayor a menor'] as $value => $label)
                    <button wire:click="$set('orden', '{{ $value }}')"
                            class="text-left text-sm px-4 py-2.5 rounded-xl transition font-medium
                                {{ $orden === $value
                                    ? 'bg-gold-500 text-white'
                                    : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Filtros extra (p.ej. Estado en admin) --}}
        {{ $extraFilters ?? '' }}

        {{-- Rango de precio --}}
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500 mb-3">Rango de precio</p>
            <div class="flex items-center gap-2">
                <input type="number"
                       wire:model.live.debounce.500ms="precioMin"
                       placeholder="Mín €"
                       min="0"
                       class="w-full text-sm border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gold-400 transition">
                <span class="text-gray-400 shrink-0">–</span>
                <input type="number"
                       wire:model.live.debounce.500ms="precioMax"
                       placeholder="Máx €"
                       min="0"
                       class="w-full text-sm border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gold-400 transition">
            </div>
        </div>

        {{-- Categorías --}}
        @php
            $roots    = array_filter($categoryOpciones, fn($c) => is_null($c['parent_id']));
            $childMap = [];
            foreach ($categoryOpciones as $c) {
                if (!is_null($c['parent_id'])) {
                    $childMap[$c['parent_id']][] = $c;
                }
            }

            $renderCat = null;
            $renderCat = function(array $cat) use (&$renderCat, $childMap): string {
                $kids = $childMap[$cat['id']] ?? [];
                $id   = $cat['id'];
                $name = e($cat['name']);

                if (!count($kids)) {
                    return <<<HTML
                    <button wire:click="\$set('categorias', [{$id}])"
                            class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-sm transition hover:bg-gray-100 dark:hover:bg-gray-800/60">
                        <span :class="\$wire.categorias.includes({$id}) ? 'text-gold-500 font-medium' : 'text-gray-700 dark:text-gray-300'">{$name}</span>
                        <span class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0 transition-colors"
                              :class="\$wire.categorias.includes({$id}) ? 'border-gold-500' : 'border-gray-400 dark:border-gray-600'">
                            <span class="w-1.5 h-1.5 rounded-full bg-gold-500 transition-opacity"
                                  :class="\$wire.categorias.includes({$id}) ? 'opacity-100' : 'opacity-0'"></span>
                        </span>
                    </button>
                    HTML;
                }

                $inner = implode('', array_map($renderCat, $kids));

                return <<<HTML
                <div x-data="{ open: false }">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800/60 transition">
                        <span>{$name}</span>
                        <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                             :class="open ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                    <div x-show="open" class="pl-3 pb-1 space-y-0.5">
                        <button wire:click="\$set('categorias', [{$id}])"
                                class="w-full flex items-center justify-between px-3 py-1.5 rounded-xl text-sm transition hover:bg-gray-100 dark:hover:bg-gray-800/60">
                            <span :class="\$wire.categorias.includes({$id}) ? 'text-gold-500 font-medium' : 'text-gray-500 dark:text-gray-400'">Ver todo en {$name}</span>
                            <span class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0 transition-colors"
                                  :class="\$wire.categorias.includes({$id}) ? 'border-gold-500' : 'border-gray-400 dark:border-gray-600'">
                                <span class="w-1.5 h-1.5 rounded-full bg-gold-500 transition-opacity"
                                      :class="\$wire.categorias.includes({$id}) ? 'opacity-100' : 'opacity-0'"></span>
                            </span>
                        </button>
                        {$inner}
                    </div>
                </div>
                HTML;
            };
        @endphp

        <div>
            <div class="flex items-center gap-2 mb-3">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">Categoría</p>
                <button x-show="$wire.categorias.length > 0"
                        @click="$wire.set('categorias', [])"
                        class="ml-auto text-xs text-gold-600 dark:text-gold-400 hover:underline shrink-0">
                    Limpiar
                </button>
            </div>

            <div class="max-h-64 overflow-y-auto -mx-1">

                {{-- Todas las categorías --}}
                <button wire:click="$set('categorias', [])"
                        class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm transition hover:bg-gray-100 dark:hover:bg-gray-800/60">
                    <span class="font-medium"
                          :class="$wire.categorias.length === 0 ? 'text-gold-500' : 'text-gray-800 dark:text-gray-200'">
                        Todas las categorías
                    </span>
                    <span class="w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0 transition-colors"
                          :class="$wire.categorias.length === 0 ? 'border-gold-500' : 'border-gray-400 dark:border-gray-600'">
                        <span class="w-2 h-2 rounded-full bg-gold-500 transition-opacity"
                              :class="$wire.categorias.length === 0 ? 'opacity-100' : 'opacity-0'"></span>
                    </span>
                </button>

                <div class="mx-3 my-1 border-t border-gray-100 dark:border-gray-700/60"></div>

                @foreach($roots as $root)
                    {!! $renderCat($root) !!}
                @endforeach

            </div>
        </div>

    </div>

    {{-- Footer --}}
    <div class="px-5 py-4 border-t border-gray-100 dark:border-gray-700 flex gap-3 shrink-0">
        <button wire:click="clearAll"
                class="flex-1 text-sm font-medium text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-gray-600 py-2.5 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 transition">
            Limpiar
        </button>
        <button @click="filtersOpen = false"
                class="flex-1 text-sm font-medium bg-gold-500 hover:bg-gold-600 text-white py-2.5 rounded-xl transition">
            Ver {{ $total }} {{ $total === 1 ? 'resultado' : 'resultados' }}
        </button>
    </div>

</div>
