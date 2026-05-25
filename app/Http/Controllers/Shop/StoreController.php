<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador de la tienda pública: listado de productos, detalle y favoritos.
 */
class StoreController extends Controller
{
    public function index()
    {
        return view('shop.index');
    }

    public function favorites()
    {
        $products = Auth::user()
            ->likedProducts()
            ->with(['images', 'category.parent', 'user.location'])
            ->latest('product_likes.created_at')
            ->get();

        return view('shop.favorites', compact('products'));
    }

    public function show(Product $product)
    {
        abort_if($product->estado === 'inactivo', 404);

        $product->load(['category.parentChain', 'images', 'user.location']);

        return view('shop.show', compact('product'));
    }
}
