{{-- Componente de subida de imágenes con vista previa y opción de eliminar --}}
{{--
    Componente: <x-image-uploader />

    Muestra un botón "Seleccionar fotos" con preview inmediato de las imágenes
    seleccionadas y posibilidad de eliminar cada una antes de enviar el formulario.
    Usa la DataTransfer API para mantener sincronizado el FileList nativo.

    No acepta props: siempre usa name="images[]".
--}}
<div x-data="{
        previews: [],
        accum: new DataTransfer(),
        handleFiles(event) {
            Array.from(event.target.files).forEach(file => {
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

    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Imágenes</label>

    <input x-ref="fileInput" type="file" name="images[]" multiple
           @change="handleFiles($event)"
           class="hidden">

    <button type="button" @click="$refs.fileInput.click()"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        Seleccionar fotos
    </button>

    <div x-show="previews.length > 0" class="mt-3 flex flex-wrap gap-3">
        <template x-for="(src, index) in previews" :key="index">
            <div class="relative group">
                <img :src="src" class="h-24 w-24 object-cover rounded-xl border border-gray-200 dark:border-gray-600">
                <button type="button" @click="remove(index)"
                        class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full text-xs flex items-center justify-center shadow opacity-0 group-hover:opacity-100 transition-opacity">
                    ✕
                </button>
            </div>
        </template>
    </div>
</div>
