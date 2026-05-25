<?php
// Rutas principales de la aplicación: tienda pública, chat, panel de administración y perfil de usuario.

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Shop\ChatController;
use App\Http\Controllers\Shop\ProfileController;
use App\Http\Controllers\Shop\PublishController;
use App\Http\Controllers\Shop\StoreController;
use App\Http\Controllers\Shop\UserProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tienda pública (sin autenticación)
|--------------------------------------------------------------------------
*/
Route::get('/', [StoreController::class, 'index'])->name('store.index');
Route::get('/producto/{product}', [StoreController::class, 'show'])->name('store.show');
Route::get('/mis-favoritos', [StoreController::class, 'favorites'])->middleware('auth')->name('store.favorites');
Route::get('/publicar',  [PublishController::class, 'create'])->middleware(['auth', 'verified'])->name('publish.create');
Route::post('/publicar', [PublishController::class, 'store'])->middleware(['auth', 'verified'])->name('publish.store');
Route::get('/producto/{product}/editar',       [PublishController::class, 'edit'])->middleware('auth')->name('publish.edit');
Route::put('/producto/{product}',              [PublishController::class, 'update'])->middleware('auth')->name('publish.update');
Route::delete('/producto/{product}',           [PublishController::class, 'destroy'])->middleware('auth')->name('publish.destroy');
Route::patch('/producto/{product}/vendido',   [PublishController::class, 'markAsSold'])->middleware('auth')->name('publish.sold');
Route::patch('/producto/{product}/reservar',  [PublishController::class, 'markAsReserved'])->middleware('auth')->name('publish.reserve');
Route::patch('/producto/{product}/quitar-reserva', [PublishController::class, 'unreserve'])->middleware('auth')->name('publish.unreserve');
Route::patch('/producto/{product}/reactivar', [PublishController::class, 'reactivate'])->middleware('auth')->name('publish.reactivate');

/*
|--------------------------------------------------------------------------
| Chat
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/mis-mensajes',                      [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{product}',                    [ChatController::class, 'show'])->name('chat.show');
    Route::get('/chat/{product}/vendedor/{buyer}',    [ChatController::class, 'showAsSeller'])->name('chat.seller');
    Route::get('/chat/{product}/{user}',             [ChatController::class, 'showThread'])->name('chat.thread');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
| Toda la lógica de datos vive en DashboardController@index.
*/
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'admin'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Productos
|--------------------------------------------------------------------------
| Crear/editar/borrar los propios: cualquier usuario autenticado.
| Listar todos y gestionar categorías: solo admin.
*/

Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('/admin/productos',                  [ProductController::class, 'index'])->name('products.index');
    Route::post('/admin/productos',                 [ProductController::class, 'store'])->name('products.store');
    Route::get('/admin/productos/crear',            [ProductController::class, 'create'])->name('products.create');
    Route::get('/admin/productos/{product}',        [ProductController::class, 'show'])->name('products.show');
    Route::get('/admin/productos/{product}/editar', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/admin/productos/{product}',        [ProductController::class, 'update'])->name('products.update');
    Route::delete('/admin/productos/{product}',     [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/admin/usuarios',                        [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/usuarios/crear',                  [UserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/usuarios',                       [UserController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/usuarios/{user}',                 [UserController::class, 'show'])->name('admin.users.show');
    Route::get('/admin/usuarios/{user}/editar',          [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/usuarios/{user}',                 [UserController::class, 'update'])->name('admin.users.update');
    Route::patch('/admin/usuarios/{user}/alternar-admin', [UserController::class, 'toggleAdmin'])->name('admin.users.toggle-admin');
    Route::post('/admin/usuarios/{user}/avatar',          [UserController::class, 'updateAvatar'])->name('admin.users.avatar');
    Route::delete('/admin/usuarios/{user}/avatar',        [UserController::class, 'deleteAvatar'])->name('admin.users.avatar.delete');
    Route::delete('/admin/usuarios/{user}',               [UserController::class, 'destroy'])->name('admin.users.destroy');
    Route::get('/admin/usuarios/{user}/conversacion/{product}', [UserController::class, 'showConversation'])->name('admin.users.conversation');

    Route::get('/admin/categorias',                    [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/admin/estadisticas', \App\Livewire\Admin\Charts::class)->name('admin.stats');
    Route::post('/admin/categorias',                   [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/admin/categorias/crear',              [CategoryController::class, 'create'])->name('categories.create');
    Route::get('/admin/categorias/{category}',         [CategoryController::class, 'show'])->name('categories.show');
    Route::get('/admin/categorias/{category}/editar',  [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/admin/categorias/{category}',         [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/admin/categorias/{category}',      [CategoryController::class, 'destroy'])->name('categories.destroy');
});

/*
|--------------------------------------------------------------------------
| Perfil de usuario
|--------------------------------------------------------------------------
| Edición, actualización y eliminación del perfil. Solo requiere autenticación.
*/
Route::middleware('auth')->group(function () {
    Route::get('/admin/perfil',      [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/perfil',          [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/perfil/avatar',    [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::delete('/perfil/avatar',  [ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');
    Route::delete('/perfil',         [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/mi-perfil', [ProfileController::class, 'storeEdit'])->name('profile.store');
    Route::get('/mis-productos', [ProfileController::class, 'myProducts'])->name('profile.my-products');
});

Route::get('/usuarios/{user}', [UserProfileController::class, 'show'])->name('users.profile');

Route::middleware('auth')->get('/mensajes/no-leidos', function () {
    return response()->json(['count' => Auth::user()->unreadThreadsCount()]);
})->name('api.unread.count');

// Rutas de autenticación generadas por Laravel Breeze (login, registro, etc.)
require __DIR__.'/auth.php';
