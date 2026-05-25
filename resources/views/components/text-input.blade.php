{{-- Campo de texto genérico con estilos Tailwind y soporte para modo oscuro --}}
@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:border-gold-500 focus:ring-gold-400 rounded-xl shadow-sm']) }}>
