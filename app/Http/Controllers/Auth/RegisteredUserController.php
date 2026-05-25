<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserPasswordRules;
use App\Models\Location;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $locations = Location::orderBy('name')->get();

        return view('auth.register', compact('locations'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password'    => UserPasswordRules::required(),
            'location_id' => ['required', 'exists:locations,id'],
        ], array_merge(UserPasswordRules::messages(), [
            'name.required'        => 'El nombre es obligatorio.',
            'email.required'       => 'El correo electrónico es obligatorio.',
            'email.email'          => 'El correo electrónico no es válido.',
            'email.unique'         => 'Este correo electrónico ya está registrado.',
            'location_id.required' => 'La ubicación es obligatoria.',
            'location_id.exists'   => 'La ubicación seleccionada no es válida.',
        ]));

        $user = User::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'location_id' => $request->location_id,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('store.index', absolute: false));
    }
}
