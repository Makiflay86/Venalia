{{-- Página de registro de nuevo usuario --}}
<x-guest-layout>

    <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white mb-1">Crea tu cuenta</h2>
    <p class="text-sm text-gray-500 dark:text-gray-400 mb-8">Únete a Venalia y empieza a comprar y vender</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-5" novalidate>
        @csrf

        {{-- Nombre --}}
        <div class="field-group">
            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Nombre <span class="asterisk {{ $errors->has('name') ? 'text-red-500' : 'text-gray-400' }}">*</span>
            </label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                                      required autocomplete="name"
                   class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300 dark:border-gray-600' }} bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gold-400 focus:border-transparent transition text-sm">
            @if($errors->has('name'))
                <p class="field-error mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $errors->first('name') }}</p>
            @endif
        </div>

        {{-- Email --}}
        <div class="field-group">
            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Correo electrónico <span class="asterisk {{ $errors->has('email') ? 'text-red-500' : 'text-gray-400' }}">*</span>
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                      required autocomplete="username"
                   class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300 dark:border-gray-600' }} bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gold-400 focus:border-transparent transition text-sm">
            @if($errors->has('email'))
                <p class="field-error mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $errors->first('email') }}</p>
            @endif
        </div>

        {{-- Contraseña --}}
        <div class="field-group">
            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Contraseña <span class="asterisk {{ $errors->has('password') ? 'text-red-500' : 'text-gray-400' }}">*</span>
            </label>
            <x-password-input id="password" required autocomplete="new-password"
                class="w-full px-4 py-2.5 pr-11 rounded-xl border {{ $errors->has('password') ? 'border-red-500' : 'border-gray-300 dark:border-gray-600' }} bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gold-400 focus:border-transparent transition text-sm" />
            <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Entre 8 y 16 caracteres, incluyendo al menos un símbolo (ej: !, @, #, $).</p>
            @if($errors->has('password'))
                <p class="field-error mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $errors->first('password') }}</p>
            @endif
        </div>

        {{-- Ubicación --}}
        <div class="field-group">
            <label for="location_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Ubicación <span class="asterisk {{ $errors->has('location_id') ? 'text-red-500' : 'text-gray-400' }}">*</span>
            </label>
            <select id="location_id" name="location_id" required
                    class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('location_id') ? 'border-red-500' : 'border-gray-300 dark:border-gray-600' }} bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-gold-400 focus:border-transparent transition text-sm">
                <option value="">Selecciona tu ciudad</option>
                @foreach($locations as $location)
                    <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
                        {{ $location->name }}
                    </option>
                @endforeach
            </select>
            @if($errors->has('location_id'))
                <p class="field-error mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $errors->first('location_id') }}</p>
            @endif
        </div>

        {{-- Confirmar contraseña --}}
        <div class="field-group">
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Confirmar contraseña <span class="asterisk {{ $errors->has('password_confirmation') || $errors->has('password') ? 'text-red-500' : 'text-gray-400' }}">*</span>
            </label>
            <x-password-input id="password_confirmation" required autocomplete="new-password"
                class="w-full px-4 py-2.5 pr-11 rounded-xl border {{ $errors->has('password_confirmation') || $errors->has('password') ? 'border-red-500' : 'border-gray-300 dark:border-gray-600' }} bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gold-400 focus:border-transparent transition text-sm" />
            @if($errors->has('password_confirmation'))
                <p class="field-error mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $errors->first('password_confirmation') }}</p>
            @endif
        </div>

        {{-- Botón --}}
        <button type="submit"
                class="w-full bg-gold-600 hover:bg-gold-700 text-white font-bold py-3 rounded-xl transition shadow-md hover:shadow-lg">
            Crear cuenta
        </button>

        {{-- Login --}}
        <p class="text-center text-sm text-gray-500 dark:text-gray-400">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}" class="text-gold-600 dark:text-gold-400 font-semibold hover:underline">
                Inicia sesión
            </a>
        </p>
    </form>

    @vite('resources/js/auth.js')

</x-guest-layout>
