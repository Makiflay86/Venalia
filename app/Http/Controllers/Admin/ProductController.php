<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\HandlesProductImages;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Controlador que gestiona las operaciones sobre productos (panel admin).
 * Rutas asociadas (todas requieren auth + verified + admin):
 *   GET    /products                → index()
 *   GET    /products/create         → create()
 *   POST   /products                → store()
 *   GET    /products/{product}      → show()
 *   GET    /products/{product}/edit → edit()
 *   PUT    /products/{product}      → update()
 *   DELETE /products/{product}      → destroy()
 */
class ProductController extends Controller
{
    use HandlesProductImages;
    /** Lista todos los productos (el filtro reactivo lo gestiona el componente Livewire ProductList). */
    public function index()
    {
        return view('admin.products.index');
    }

    /** Muestra el formulario para crear un nuevo producto. */
    public function create()
    {
        $categoryOptions = Category::flatOptions();
        $users = User::orderBy('name')->get(['id', 'name', 'email']);

        return view('admin.products.create', compact('categoryOptions', 'users'));
    }

    /** Valida y guarda un nuevo producto junto con sus imágenes. */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio'      => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'user_id'     => 'required|exists:users,id',
            'images.*'    => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        DB::transaction(function () use ($request, $validatedData) {
            $product = Product::create($validatedData);

            if ($request->hasFile('images')) {
                $this->storeProductImages($product, $request->file('images'));
            }
        });

        return redirect()->route('products.index')
            ->with('success', 'Producto creado correctamente.');
    }

    /** Muestra el detalle de un producto. */
    public function show(Product $product)
    {
        $product->load(['images', 'category.parent.parent.parent.parent', 'user.location']);

        return view('admin.products.show', compact('product'));
    }

    /** Muestra el formulario para editar un producto existente. */
    public function edit(Product $product)
    {
        $product->load('images');
        $categoryOptions = Category::flatOptions();
        $users = User::orderBy('name')->get(['id', 'name', 'email']);

        return view('admin.products.edit', compact('product', 'categoryOptions', 'users'));
    }

    /** Valida y actualiza un producto. Las imágenes nuevas se añaden a las existentes. */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio'      => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'user_id'     => 'required|exists:users,id',
            'images.*'    => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        DB::transaction(function () use ($request, $product) {
            $product->update($request->only('nombre', 'descripcion', 'precio', 'category_id', 'user_id', 'estado'));

            if ($request->filled('delete_images')) {
                $this->deleteProductImages($product, $request->delete_images);
            }

            if ($request->hasFile('images')) {
                $this->storeProductImages($product, $request->file('images'));
            }
        });

        return redirect()->route('products.show', $product)
            ->with('success', 'Producto actualizado correctamente.');
    }

    /** Elimina un producto y sus imágenes del storage. */
    public function destroy(Product $product)
    {
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
}
