<?php

namespace App\Http\Requests;

/**
 * Reglas de validación de contraseña reutilizables.
 * Usadas en RegisteredUserController, Admin\UserController (store/update).
 */
class UserPasswordRules
{
    public static function required(): array
    {
        return ['required', 'confirmed', 'min:8', 'max:16', 'regex:/[^a-zA-Z0-9]/'];
    }

    public static function nullable(): array
    {
        return ['nullable', 'confirmed', 'min:8', 'max:16', 'regex:/[^a-zA-Z0-9]/'];
    }

    public static function messages(): array
    {
        return [
            'password.required'  => 'La contraseña es obligatoria.',
            'password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
            'password.max'       => 'La contraseña no puede superar los 16 caracteres.',
            'password.regex'     => 'La contraseña debe incluir al menos un símbolo especial (ej: !, @, #, $...).',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ];
    }
}
