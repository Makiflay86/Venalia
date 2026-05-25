<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\HandlesProductImages;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Gestiona la publicación, edición, eliminación y cambios de estado de productos por parte del usuario.
 */
class PublishController extends Controller
{
    use HandlesProductImages;

    public function create()
    {
        $categoryOptions = Category::flatOptions();

        return view('shop.publish', compact('categoryOptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio'      => 'required|numeric|min:0|max:99999999.99',
            'category_id' => 'required|exists:categories,id',
            'images.*'    => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        DB::transaction(function () use ($request, $validated) {
            $product = Product::create($validated + ['user_id' => Auth::id()]);

            if ($request->hasFile('images')) {
                $this->storeProductImages($product, $request->file('images'));
            }
        });

        return redirect()->route('store.index')->with('success', '¡Producto publicado correctamente!');
    }

    public function edit(Product $product)
    {
        $this->authorize('modify', $product);

        $product->load('images');
        $categoryOptions = Category::flatOptions();

        return view('shop.edit', compact('product', 'categoryOptions'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorize('modify', $product);

        $request->validate([
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio'      => 'required|numeric|min:0|max:99999999.99',
            'category_id' => 'required|exists:categories,id',
            'images.*'    => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        DB::transaction(function () use ($request, $product) {
            $product->update($request->only('nombre', 'descripcion', 'precio', 'category_id'));

            if ($request->filled('delete_images')) {
                $this->deleteProductImages($product, $request->delete_images);
            }

            if ($request->hasFile('images')) {
                $this->storeProductImages($product, $request->file('images'));
            }
        });

        return redirect()->route('store.show', $product)->with('success', '¡Producto actualizado correctamente!');
    }

    public function destroy(Product $product)
    {
        $this->authorize('modify', $product);

        $product->load('images');

        foreach ($product->images as $image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($image->path);
        }

        $product->delete();

        return redirect()->route('profile.store')->with('success', '¡Producto eliminado correctamente!');
    }

    public function markAsSold(Product $product)
    {
        $this->authorize('modify', $product);

        $product->update(['estado' => 'vendido']);

        return back()->with('success', '¡Producto marcado como vendido!');
    }

    public function markAsReserved(Product $product)
    {
        $this->authorize('modify', $product);

        $product->update(['estado' => 'reservado']);

        return back()->with('success', '¡Producto marcado como reservado!');
    }

    public function unreserve(Product $product)
    {
        $this->authorize('modify', $product);

        $product->update(['estado' => 'activo']);

        return back()->with('success', '¡Reserva cancelada correctamente!');
    }

    public function reactivate(Product $product)
    {
        $this->authorize('modify', $product);

        $product->update(['estado' => 'activo']);

        return back()->with('success', '¡Producto reactivado correctamente!');
    }
}
