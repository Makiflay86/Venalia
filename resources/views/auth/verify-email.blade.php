{{-- Página de verificación de correo electrónico tras el registro --}}
<x-guest-layout>

    <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white mb-1">Verifica tu correo</h2>
    <p class="text-sm text-gray-500 dark:text-gray-400 mb-8">
        Gracias por registrarte. Antes de continuar, haz clic en el enlace que te hemos enviado por correo.
        Si no lo has recibido, podemos enviarte otro.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 text-sm text-green-600 dark:text-green-400 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 px-4 py-3 rounded-xl">
            Se ha enviado un nuevo enlace de verificación a tu dirección de correo.
        </div>
    @endif

    <div class="flex flex-col gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit"
                    class="w-full bg-gold-600 hover:bg-gold-700 text-white font-bold py-3 rounded-xl transition shadow-md hover:shadow-lg">
                Reenviar correo de verificación
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full border border-gray-600 dark:border-gray-600 hover:border-gold-500 text-gray-300 hover:text-gold-500 font-semibold py-3 rounded-xl transition">
                Cerrar sesión
            </button>
        </form>
    </div>

</x-guest-layout>
