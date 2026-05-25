<?php

namespace App\Livewire\Shop;

use App\Livewire\Concerns\BaseProductList;
use Illuminate\Database\Eloquent\Builder;

/**
 * Listado público de productos de la tienda, mostrando solo los activos y reservados.
 */
class ProductList extends BaseProductList
{
    protected function applyExtraFilters(Builder $query): void
    {
        $query->whereIn('estado', ['activo', 'reservado']);
    }

    protected function viewName(): string
    {
        return 'livewire.shop.product-list';
    }
}
