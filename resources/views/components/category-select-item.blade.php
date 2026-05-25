{{-- Elemento recursivo del árbol de categorías usado por category-select --}}
{{--
    Partial recursivo para renderizar un item del arbol de categorias.
    Se incluye desde <x-category-select>.

    Variables: $cat, $childMap, $depth
--}}

@php
    $kids = $childMap[$cat['id']] ?? [];
    $hasKids = count($kids) > 0;
    $pad = $depth * 1.25;
@endphp

@if($hasKids)
    <div>
        <div class="flex items-center" style="padding-left: {{ $pad }}rem">
            <button type="button"
                    @click="select({{ $cat['id'] }})"
                    class="flex-1 text-left px-3 py-2 rounded-lg text-sm transition hover:bg-gold-50 dark:hover:bg-gold-900/20 truncate"
                    :class="selected === {{ $cat['id'] }} ? 'text-gold-600 dark:text-gold-400 font-medium bg-gold-50 dark:bg-gold-900/20' : 'text-gray-700 dark:text-gray-300'">
                {{ $cat['name'] }}
            </button>
            <button type="button"
                    @click.stop="toggle({{ $cat['id'] }})"
                    class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition shrink-0">
                <svg class="w-4 h-4 transition-transform duration-200"
                     :class="isExpanded({{ $cat['id'] }}) ? 'rotate-90' : ''"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

        <div x-show="isExpanded({{ $cat['id'] }})" x-collapse>
            @foreach($kids as $child)
                @include('components.category-select-item', ['cat' => $child, 'childMap' => $childMap, 'depth' => $depth + 1])
            @endforeach
        </div>
    </div>
@else
    <button type="button"
            @click="select({{ $cat['id'] }})"
            class="w-full text-left px-3 py-2 rounded-lg text-sm transition hover:bg-gold-50 dark:hover:bg-gold-900/20 flex items-center justify-between"
            :class="selected === {{ $cat['id'] }} ? 'bg-gold-50 dark:bg-gold-900/20 text-gold-600 dark:text-gold-400 font-medium' : 'text-gray-700 dark:text-gray-300'"
            style="padding-left: {{ $pad + 0.75 }}rem">
        <span class="truncate">{{ $cat['name'] }}</span>
        <svg x-show="selected === {{ $cat['id'] }}" class="w-4 h-4 text-gold-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
    </button>
@endif
