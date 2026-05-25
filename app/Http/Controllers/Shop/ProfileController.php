<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\HandlesAvatar;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

/**
 * Gestiona el perfil del usuario autenticado: edición de datos, avatar y eliminación de cuenta.
 */
class ProfileController extends Controller
{
    use HandlesAvatar;
    /**
     * Display the user's profile form (admin panel layout).
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Display the user's profile in the shop layout.
     */
    public function storeEdit(Request $request): View
    {
        $user      = $request->user();
        $locations = Location::orderBy('name')->get();

        return view('shop.my-profile', compact('user', 'locations'));
    }

    public function myProducts(Request $request): View
    {
        $user     = $request->user();
        $products = $user->products()->with('images')->latest()->get();

        return view('shop.my-products', compact('user', 'products'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Update the user's avatar.
     */
    public function updateAvatar(Request $request): RedirectResponse
    {
        $this->saveAvatar($request, $request->user());

        return back()->with('status', 'avatar-updated');
    }

    public function deleteAvatar(Request $request): RedirectResponse
    {
        $this->removeAvatar($request->user());

        return back()->with('status', 'avatar-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
