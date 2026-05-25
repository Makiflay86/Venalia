<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\HandlesAvatar;
use App\Http\Requests\UserPasswordRules;
use App\Models\Location;
use App\Models\Message;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Gestión de usuarios desde el panel admin.
 *
 * Rutas asociadas (todas requieren auth + verified + admin):
 *   GET    /admin/usuarios                          → index()
 *   GET    /admin/usuarios/{user}                  → show()
 *   PATCH  /admin/usuarios/{user}/alternar-admin   → toggleAdmin()
 *   DELETE /admin/usuarios/{user}                  → destroy()
 */
class UserController extends Controller
{
    use HandlesAvatar;
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'customers');

        $admins = User::where('is_admin', true)->orderBy('name')->get();
        $customers = User::where('is_admin', false)->orderBy('name')->paginate(20);

        return view('admin.users.index', compact('admins', 'customers', 'tab'));
    }

    public function create()
    {
        $locations = Location::orderBy('name')->get();

        return view('admin.users.create', compact('locations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password'    => UserPasswordRules::required(),
            'location_id' => ['required', 'exists:locations,id'],
        ], UserPasswordRules::messages());

        $user = User::create([
            'name'              => $request->name,
            'email'             => $request->email,
            'password'          => Hash::make($request->password),
            'is_admin'          => $request->boolean('is_admin'),
            'location_id'       => $request->location_id,
            'email_verified_at' => now(),
        ]);

        $tab = $user->is_admin ? 'admins' : 'customers';

        return redirect()->route('admin.users.index', ['tab' => $tab])
            ->with('success', "Usuario {$user->name} creado correctamente.");
    }

    public function show(User $user)
    {
        $user->load('location')->loadCount(['products', 'likedProducts']);

        $buyerIds = Message::selectRaw('MAX(id) as id')
            ->where('thread_user_id', $user->id)
            ->groupBy('product_id', 'thread_user_id')
            ->pluck('id');

        $sellerIds = Message::selectRaw('MAX(id) as id')
            ->whereHas('product', fn ($q) => $q->where('user_id', $user->id))
            ->where('thread_user_id', '!=', $user->id)
            ->groupBy('product_id', 'thread_user_id')
            ->pluck('id');

        $threads = Message::with(['product.images', 'sender', 'threadUser'])
            ->whereIn('id', $buyerIds->merge($sellerIds)->unique())
            ->orderByDesc('created_at')
            ->get();

        return view('admin.users.show', compact('user', 'threads'));
    }

    public function edit(User $user)
    {
        $locations = Location::orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'locations'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password'    => UserPasswordRules::nullable(),
            'location_id' => ['required', 'exists:locations,id'],
        ], UserPasswordRules::messages());

        $data = [
            'name'        => $request->name,
            'email'       => $request->email,
            'is_admin'    => $request->boolean('is_admin'),
            'location_id' => $request->location_id,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function updateAvatar(Request $request, User $user)
    {
        $this->saveAvatar($request, $user);

        return back()->with('success', 'Avatar actualizado correctamente.');
    }

    public function deleteAvatar(User $user)
    {
        $this->removeAvatar($user);

        return back()->with('success', 'Avatar eliminado correctamente.');
    }

    public function showConversation(User $user, Product $product)
    {
        $messages = Message::with('sender')
            ->where('product_id', $product->id)
            ->where('thread_user_id', $user->id)
            ->orderBy('created_at')
            ->get();

        $product->load('images', 'user');

        $fromUser = request()->query('from') ? User::find(request()->query('from')) : $user;

        return view('admin.users.conversation', compact('user', 'product', 'messages', 'fromUser'));
    }

    public function toggleAdmin(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'No puedes modificar tu propio rol de administrador.');
        }

        $user->update(['is_admin' => ! $user->is_admin]);

        $msg = $user->is_admin
            ? "{$user->name} ahora es administrador."
            : "{$user->name} ya no es administrador.";

        return back()->with('success', $msg);
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta desde el panel.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "Usuario {$user->name} eliminado correctamente.");
    }
}
