<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Product;
use Illuminate\Support\Facades\Storage;

/**
 * Trait reutilizable para almacenar y eliminar imágenes de productos en el disco público.
 */
trait HandlesProductImages
{
    protected function storeProductImages(Product $product, array $files): void
    {
        foreach ($files as $image) {
            $path = $image->store('productos', 'public');
            $product->images()->create(['path' => $path]);
        }
    }

    protected function deleteProductImages(Product $product, array $ids): void
    {
        $toDelete = $product->images()->whereIn('id', $ids)->get();
        foreach ($toDelete as $img) {
            Storage::disk('public')->delete($img->path);
            $img->delete();
        }
    }
}
