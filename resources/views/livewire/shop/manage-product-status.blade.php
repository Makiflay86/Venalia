{{-- Botones para gestionar el estado del producto (reservar, vender, reactivar) --}}
<div class="col-span-2 sm:col-span-2 grid grid-cols-2 gap-3" x-data="{ openSold: false }">
    @if($product->isSold())
        <div class="col-span-2 flex items-center gap-2 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 px-5 py-3 rounded-xl font-semibold text-sm">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Este producto ya ha sido vendido
        </div>

    @elseif($product->isReserved())
        <button wire:click="toggleReserved"
                class="w-full inline-flex items-center justify-center gap-2 border-2 border-amber-500 text-amber-500 hover:bg-amber-50 dark:hover:bg-amber-900/20 font-semibold px-5 py-3 rounded-xl transition">
            Reservado
        </button>
        <button @click="openSold = true"
                class="w-full inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold px-5 py-3 rounded-xl shadow-md hover:shadow-lg transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Vendido
        </button>

    @else
        <button wire:click="toggleReserved"
                class="w-full inline-flex items-center justify-center gap-2 bg-amber-500 hover:bg-amber-600 text-white font-bold px-5 py-3 rounded-xl shadow-md hover:shadow-lg transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Reservar
        </button>
        <button @click="openSold = true"
                class="w-full inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold px-5 py-3 rounded-xl shadow-md hover:shadow-lg transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Vendido
        </button>
    @endif

    {{-- Modal confirmar vendido --}}
    <x-confirm-modal
        title="¿Marcar como vendido?"
        body="El producto desaparecerá de la tienda. Esta acción no se puede deshacer fácilmente."
        open="openSold">
        <x-slot name="icon">
            <div class="bg-green-100 dark:bg-green-900/50 rounded-full p-4">
                <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </x-slot>
        <x-slot name="action">
            <button wire:click="markAsSold" @click="openSold = false"
                    class="flex-1 px-4 py-2.5 rounded-lg bg-green-600 text-white hover:bg-green-700 font-medium transition shadow-md">
                Confirmar
            </button>
        </x-slot>
    </x-confirm-modal>
</div>
