{{-- Visor de imágenes a pantalla completa (lightbox) con navegación y zoom --}}
@props(['images', 'lazy' => true])

<div x-data="{
        open: false,
        current: 0,
        images: {{ Js::from($images ?? []) }},
        show(index) { this.current = index; this.open = true; },
        prev() { this.current = (this.current - 1 + this.images.length) % this.images.length; },
        next() { this.current = (this.current + 1) % this.images.length; },
     }"
     @keydown.escape.window="open = false"
     @keydown.arrow-left.window="open && prev()"
     @keydown.arrow-right.window="open && next()">

    @if(count($images) > 0)
        {{-- Carrusel principal --}}
        <div class="relative bg-gray-100 dark:bg-gray-900 aspect-[4/3] overflow-hidden">
            @foreach($images as $i => $path)
                <img src="{{ asset('storage/' . $path) }}"
                     @if($lazy && $i > 0) loading="lazy" @endif
                     x-show="current === {{ $i }}"
                     @click="show({{ $i }})"
                     class="absolute inset-0 w-full h-full object-contain cursor-zoom-in transition-opacity duration-200">
            @endforeach

            {{-- Flechas (solo si hay más de 1 imagen) --}}
            @if(count($images) > 1)
                <button @click.stop="prev()"
                        class="absolute left-3 top-1/2 -translate-y-1/2 bg-black/30 hover:bg-black/50 text-white rounded-full p-2.5 transition backdrop-blur-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <button @click.stop="next()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 bg-black/30 hover:bg-black/50 text-white rounded-full p-2.5 transition backdrop-blur-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>

                {{-- Dots --}}
                <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-1.5">
                    @foreach($images as $i => $_)
                        <button @click.stop="current = {{ $i }}"
                                :class="current === {{ $i }} ? 'bg-white w-4' : 'bg-white/50 w-2'"
                                class="h-2 rounded-full transition-all duration-300">
                        </button>
                    @endforeach
                </div>

                {{-- Contador --}}
                <span class="absolute top-3 right-3 bg-black/40 text-white text-xs font-medium px-2.5 py-1 rounded-full backdrop-blur-sm"
                      x-text="(current + 1) + ' / {{ count($images) }}'"></span>
            @endif
        </div>

        {{-- Miniaturas (solo si hay más de 1 imagen) --}}
        @if(count($images) > 1)
            <div class="flex gap-2 p-3 bg-gray-50 dark:bg-gray-800/50 overflow-x-auto border-t border-gray-100 dark:border-gray-700">
                @foreach($images as $i => $path)
                    <button type="button" @click="current = {{ $i }}"
                            class="shrink-0 relative rounded-lg overflow-hidden transition-all"
                            :class="current === {{ $i }} ? 'ring-2 ring-gold-500 ring-offset-1' : 'opacity-50 hover:opacity-80'">
                        <img src="{{ asset('storage/' . $path) }}"
                             loading="lazy"
                             class="h-14 w-14 object-cover">
                    </button>
                @endforeach
            </div>
        @endif

    @else
        {{-- Sin imágenes --}}
        <div class="aspect-[4/3] bg-gray-100 dark:bg-gray-900 flex flex-col items-center justify-center gap-3 text-gray-300 dark:text-gray-600">
            <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span class="text-sm">Sin imágenes</span>
        </div>
    @endif

    {{-- Modal lightbox --}}
    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="open = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/85 cursor-zoom-out"
         style="display:none">

        <button @click="open = false"
                class="absolute top-4 right-4 text-white/70 hover:text-white transition">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <div @click.stop class="flex items-center justify-center max-h-[90vh] max-w-[90vw] cursor-default">
            <template x-for="(path, index) in images" :key="index">
                <img x-show="current === index"
                     :src="'/storage/' + path"
                     class="max-h-[90vh] max-w-[90vw] object-contain rounded-xl shadow-2xl">
            </template>
        </div>

        @if(count($images) > 1)
            <button @click.stop="prev()"
                    class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/15 hover:bg-white/30 text-white rounded-full p-3 transition backdrop-blur-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            <button @click.stop="next()"
                    class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/15 hover:bg-white/30 text-white rounded-full p-3 transition backdrop-blur-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        @endif
    </div>
</div>
