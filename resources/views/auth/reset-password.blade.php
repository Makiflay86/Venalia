{{-- Formulario para establecer una nueva contraseña --}}
<x-guest-layout>

    <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white mb-1">Nueva contraseña</h2>
    <p class="text-sm text-gray-500 dark:text-gray-400 mb-8">Elige una contraseña segura para tu cuenta.</p>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="field-group">
            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Correo electrónico <span class="asterisk {{ $errors->has('email') ? 'text-red-500' : 'text-gray-400' }}">*</span>
            </label>
            <input id="email" type="email" name="email"
                   value="{{ old('email', $request->email) }}"
                   required autocomplete="username"
                   class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300 dark:border-gray-600' }} bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gold-400 focus:border-transparent transition text-sm">
            @if($errors->has('email'))
                <p class="field-error mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $errors->first('email') }}</p>
            @endif
        </div>

        <div class="field-group">
            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Nueva contraseña <span class="asterisk {{ $errors->has('password') ? 'text-red-500' : 'text-gray-400' }}">*</span>
            </label>
            <x-password-input id="password" required autocomplete="new-password"
                class="w-full px-4 py-2.5 pr-11 rounded-xl border {{ $errors->has('password') ? 'border-red-500' : 'border-gray-300 dark:border-gray-600' }} bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gold-400 focus:border-transparent transition text-sm" />
            @if($errors->has('password'))
                <p class="field-error mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $errors->first('password') }}</p>
            @endif
        </div>

        <div class="field-group">
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Confirmar contraseña <span class="asterisk {{ $errors->has('password_confirmation') ? 'text-red-500' : 'text-gray-400' }}">*</span>
            </label>
            <x-password-input id="password_confirmation" required autocomplete="new-password"
                class="w-full px-4 py-2.5 pr-11 rounded-xl border {{ $errors->has('password_confirmation') ? 'border-red-500' : 'border-gray-300 dark:border-gray-600' }} bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gold-400 focus:border-transparent transition text-sm" />
            @if($errors->has('password_confirmation'))
                <p class="field-error mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $errors->first('password_confirmation') }}</p>
            @endif
        </div>

        <button type="submit"
                class="w-full bg-gold-600 hover:bg-gold-700 text-white font-bold py-3 rounded-xl transition shadow-md hover:shadow-lg">
            Restablecer contraseña
        </button>

        <a href="{{ route('login') }}"
           class="block w-full text-center border border-gray-600 dark:border-gray-600 hover:border-gold-500 text-gray-300 hover:text-gold-500 font-semibold py-3 rounded-xl transition">
            Volver al inicio de sesión
        </a>
    </form>

    @vite('resources/js/auth.js')

</x-guest-layout>
