{{-- Modal de confirmación para acciones destructivas controlado con Alpine.js --}}
{{--
    Componente: <x-confirm-modal />

    Modal de confirmación de acción destructiva, controlado por Alpine.js.
    El padre envuelve el componente dentro de un elemento con x-data que
    define la variable de visibilidad (default: "open").

    Props:
      $title  — Título. Default: "¿Confirmar acción?"
      $body   — Texto descriptivo (acepta HTML). Default: "Esta acción no se puede deshacer."
      $open   — Nombre de la variable Alpine que controla la visibilidad. Default: "open"

    Slots nombrados:
      icon    — Icono dentro del círculo coloreado (SVG). Opcional.
      action  — Botón o formulario de confirmación (obligatorio).

    Ejemplo de uso (eliminar con form DELETE):
        <div x-data="{ open: false }">
            <button @click="open = true">Eliminar</button>
            <x-confirm-modal title="¿Eliminar producto?" :body="'No se puede deshacer.'">
                <x-slot name="icon">
                    <div class="bg-red-100 dark:bg-red-900/50 rounded-full p-4">
                        <svg class="w-8 h-8 text-red-600 dark:text-red-400" .../>
                    </div>
                </x-slot>
                <x-slot name="action">
                    <form action="{{ route('...') }}" method="POST" class="flex-1">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2.5 rounded-lg bg-red-600 text-white ...">
                            Sí, eliminar
                        </button>
                    </form>
                </x-slot>
            </x-confirm-modal>
        </div>
--}}

@props([
    'title' => '¿Confirmar acción?',
    'body'  => 'Esta acción no se puede deshacer.',
    'open'  => 'open',
])

<div x-show="{{ $open }}"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click.stop="{{ $open }} = false"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60"
     style="display: none;"
     @keydown.escape.window="{{ $open }} = false">

    <div x-show="{{ $open }}"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         @click.stop
         @click.outside="{{ $open }} = false"
         class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-gray-700 p-8 max-w-sm w-full">

        @isset($icon)
            <div class="flex justify-center mb-5">
                {{ $icon }}
            </div>
        @endisset

        <h3 class="text-lg font-bold text-gray-900 dark:text-white text-center">
            {{ $title }}
        </h3>
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 text-center">
            {!! $body !!}
        </p>

        <div class="mt-6 flex gap-3">
            <button @click="{{ $open }} = false"
                    class="flex-1 px-4 py-2.5 rounded-lg border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition">
                Cancelar
            </button>
            {{ $action }}
        </div>
    </div>
</div>
