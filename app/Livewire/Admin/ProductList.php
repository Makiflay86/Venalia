<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\BaseProductList;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;

/**
 * Lista de productos del panel admin. Hereda toda la lógica de filtros y
 * paginación de BaseProductList y añade únicamente el filtro por estado.
 */
class ProductList extends BaseProductList
{
    #[Url]
    public string $estado = '';

    public function updatedEstado(): void
    {
        $this->perPage = 30;
    }

    public function clearAll(): void
    {
        parent::clearAll();
        $this->estado = '';
    }

    protected function applyExtraFilters(Builder $query): void
    {
        if ($this->estado !== '') {
            $query->where('estado', $this->estado);
        }
    }

    protected function viewName(): string
    {
        return 'livewire.admin.product-list';
    }
}
