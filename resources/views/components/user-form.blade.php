{{-- Formulario reutilizable para crear y editar usuarios en el admin --}}
{{--
    Componente reutilizable para crear/editar usuarios (admin).

    Props:
      - $action       (string)     URL del form
      - $method        (string)     GET|POST|PUT|PATCH (default POST)
      - $user          (User|null)  modelo al editar, null al crear
      - $locations     (Collection) lista de ubicaciones disponibles
      - $submitLabel   (string)     texto del boton submit
      - $cancelUrl     (string)     URL del enlace cancelar
--}}

@props([
    'action',
    'method'      => 'POST',
    'user'        => null,
    'locations'   => collect(),
    'submitLabel' => 'Guardar',
    'cancelUrl'   => '#',
])

@php
    $isEdit     = $user !== null;
    $realMethod = strtoupper($method);
    $formMethod = in_array($realMethod, ['GET','POST']) ? $realMethod : 'POST';
@endphp

{{-- Avatar (solo edicion) --}}
@if($isEdit)
    <div class="mb-6">
        <h3 class="text-base font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Foto de perfil
        </h3>

        <div class="flex items-center gap-5">
            <div class="relative group shrink-0">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}"
                         class="w-16 h-16 rounded-full object-cover border-2 border-gray-200 dark:border-gray-600">
                    <form action="{{ route('admin.users.avatar.delete', $user) }}" method="POST" class="absolute -top-1 -right-1 z-10">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="w-5 h-5 rounded-full bg-red-500 hover:bg-red-600 text-white flex items-center justify-center shadow transition"
                                title="Eliminar foto">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </form>
                @else
                    <div class="w-16 h-16 rounded-full bg-gold-500 flex items-center justify-center text-white text-2xl font-bold border-2 border-gold-400">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <label for="avatar-input"
                       class="absolute inset-0 flex items-center justify-center bg-black/40 rounded-full opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer"
                       title="Cambiar foto">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </label>
                <form action="{{ route('admin.users.avatar', $user) }}" method="POST" enctype="multipart/form-data" id="avatar-form">
                    @csrf
                    <input id="avatar-input" type="file" name="avatar" accept="image/*" class="hidden"
                           onchange="document.getElementById('avatar-form').submit()">
                </form>
            </div>
            <div>
                <p class="font-semibold text-gray-900 dark:text-white">{{ $user->name }}</p>
                <p class="text-sm text-gray-400 dark:text-gray-500">Haz clic en la foto para cambiarla</p>
            </div>
        </div>
    </div>

    <div class="border-t border-gray-100 dark:border-gray-700 my-6"></div>
@endif

<form action="{{ $action }}" method="{{ $formMethod }}" class="space-y-8" novalidate>
    @csrf
    @if(!in_array($realMethod, ['GET','POST']))
        @method($realMethod)
    @endif

    {{-- Seccion: Datos personales --}}
    <div>
        <h3 class="text-base font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            Datos personales
        </h3>

        <div class="space-y-4">
            {{-- Nombre --}}
            <div class="field-group">
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Nombre <span class="{{ $errors->has('name') ? 'text-red-500' : 'text-gray-400' }}">*</span>
                </label>
                <input id="name" type="text" name="name"
                       value="{{ old('name', $isEdit ? $user->name : '') }}"
                       required autofocus
                       class="w-full bg-white dark:bg-gray-700 {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300 dark:border-gray-600' }} text-gray-900 dark:text-white rounded-xl shadow-sm focus:border-gold-500 focus:ring-gold-500 transition">
                @if($errors->has('name'))
                    <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $errors->first('name') }}</p>
                @endif
            </div>

            {{-- Ubicación --}}
            <div class="field-group">
                <label for="location_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Ubicación <span class="{{ $errors->has('location_id') ? 'text-red-500' : 'text-gray-400' }}">*</span>
                </label>
                <select id="location_id" name="location_id" required
                        class="w-full bg-white dark:bg-gray-700 {{ $errors->has('location_id') ? 'border-red-500' : 'border-gray-300 dark:border-gray-600' }} text-gray-900 dark:text-white rounded-xl shadow-sm focus:border-gold-500 focus:ring-gold-500 transition">
                    <option value="">Selecciona una ciudad</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ old('location_id', $isEdit ? $user->location_id : '') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }}
                        </option>
                    @endforeach
                </select>
                @if($errors->has('location_id'))
                    <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $errors->first('location_id') }}</p>
                @endif
            </div>

            {{-- Email --}}
            <div class="field-group">
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Email <span class="{{ $errors->has('email') ? 'text-red-500' : 'text-gray-400' }}">*</span>
                </label>
                <input id="email" type="email" name="email"
                       value="{{ old('email', $isEdit ? $user->email : '') }}"
                       required
                       class="w-full bg-white dark:bg-gray-700 {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300 dark:border-gray-600' }} text-gray-900 dark:text-white rounded-xl shadow-sm focus:border-gold-500 focus:ring-gold-500 transition">
                @if($errors->has('email'))
                    <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $errors->first('email') }}</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Seccion: Seguridad --}}
    <div>
        <h3 class="text-base font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
            Seguridad
            @if($isEdit)
                <span class="text-gray-400 font-normal text-sm">(dejar en blanco para no cambiar)</span>
            @endif
        </h3>

        <div class="space-y-4">
            {{-- Contraseña --}}
            <div class="field-group">
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    {{ $isEdit ? 'Nueva contraseña' : 'Contraseña' }}
                    @if(!$isEdit)
                        <span class="{{ $errors->has('password') ? 'text-red-500' : 'text-gray-400' }}">*</span>
                    @endif
                </label>
                <x-password-input id="password" :required="!$isEdit"
                    class="w-full bg-white dark:bg-gray-700 {{ $errors->has('password') ? 'border-red-500' : 'border-gray-300 dark:border-gray-600' }} text-gray-900 dark:text-white rounded-xl shadow-sm focus:border-gold-500 focus:ring-gold-500 transition pr-11" />
                @if($errors->has('password'))
                    <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $errors->first('password') }}</p>
                @endif
            </div>

            {{-- Confirmar contraseña --}}
            <div class="field-group">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Confirmar contraseña
                    @if(!$isEdit)
                        <span class="{{ $errors->has('password') ? 'text-red-500' : 'text-gray-400' }}">*</span>
                    @endif
                </label>
                <x-password-input id="password_confirmation" :required="!$isEdit"
                    class="w-full bg-white dark:bg-gray-700 {{ $errors->has('password') ? 'border-red-500' : 'border-gray-300 dark:border-gray-600' }} text-gray-900 dark:text-white rounded-xl shadow-sm focus:border-gold-500 focus:ring-gold-500 transition pr-11" />
            </div>
        </div>
    </div>

    {{-- Seccion: Permisos --}}
    @php
        $showAdminToggle = !$isEdit || ($user->id !== Auth::id());
    @endphp
    @if($showAdminToggle)
        <div>
            <h3 class="text-base font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                Permisos
            </h3>

            <label for="is_admin" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 cursor-pointer hover:border-gold-400 transition">
                <input type="checkbox" name="is_admin" id="is_admin" value="1"
                       {{ old('is_admin', $isEdit ? $user->is_admin : false) ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-gray-300 dark:border-gray-600 text-gold-600 focus:ring-gold-500">
                <div>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Administrador</span>
                    <p class="text-xs text-gray-400 dark:text-gray-500">Acceso completo al panel de administracion</p>
                </div>
            </label>
        </div>
    @endif

    {{-- Acciones --}}
    <div class="flex items-center gap-4 pt-4 border-t border-gray-100 dark:border-gray-700">
        <button type="submit"
                class="bg-gold-600 text-white px-6 py-2.5 rounded-xl font-medium hover:bg-gold-700 transition shadow-md hover:shadow-lg">
            {{ $submitLabel }}
        </button>
        <a href="{{ $cancelUrl }}"
           class="text-gray-600 dark:text-gray-400 hover:text-red-500 dark:hover:text-red-400 font-medium transition"
           wire:navigate.hover>
            Cancelar
        </a>
    </div>
</form>
