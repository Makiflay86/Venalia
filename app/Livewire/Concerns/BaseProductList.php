<?php

namespace App\Livewire\Concerns;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Clase base compartida entre Shop\ProductList y Admin\ProductList.
 *
 * Diferencias que cada subclase gestiona:
 *  - Shop:  aplica whereIn('estado', ['activo', 'reservado']) siempre.
 *  - Admin: expone $estado como filtro opcional y usa el prefijo de tabla.
 *
 * El método hook applyExtraFilters() se sobrescribe en cada subclase.
 * El método viewName() devuelve la vista Blade correspondiente.
 */
abstract class BaseProductList extends Component
{
    #[Url(as: 'cats')]
    public array $categorias = [];

    #[Url]
    public string $buscar = '';

    #[Url]
    public string $orden = '';

    #[Url]
    public string $precioMin = '';

    #[Url]
    public string $precioMax = '';

    public int  $perPage = 30;
    public bool $hasMore = false;

    public function mount(): void
    {
        $this->categorias = array_map('intval', $this->categorias);
    }

    public function loadMore(): void
    {
        $this->perPage += 30;
    }

    public function updatedCategorias(): void { $this->perPage = 30; }
    public function updatedOrden(): void      { $this->perPage = 30; }
    public function updatedBuscar(): void     { $this->perPage = 30; }
    public function updatedPrecioMin(): void  { $this->perPage = 30; }
    public function updatedPrecioMax(): void  { $this->perPage = 30; }

    public function clearAll(): void
    {
        $this->categorias = [];
        $this->buscar     = '';
        $this->precioMin  = '';
        $this->precioMax  = '';
        $this->perPage    = 30;
    }

    public function render()
    {
        // ── Lista plana de categorías para la navegación Alpine ─────────────
        $categoryOpciones = Category::orderBy('name')->get(['id', 'name', 'parent_id'])->toArray();

        // ── Query base ───────────────────────────────────────────────────────
        $query = Product::with(['category', 'images', 'user.location'])->latest();

        if (!empty($this->categorias)) {
            $filterIds = [];
            foreach (Category::with('allChildren')->findMany($this->categorias) as $cat) {
                $filterIds = array_merge($filterIds, $cat->allDescendantIds());
            }
            $query->whereIn('category_id', array_unique($filterIds));
        }

        if ($this->buscar !== '') {
            $buscar = str_replace(['%', '_'], ['\%', '\_'], $this->buscar);
            $query->where(function (Builder $q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('descripcion', 'like', "%{$buscar}%");
            });
        }

        if ($this->precioMin !== '') {
            $query->where('precio', '>=', (float) $this->precioMin);
        }

        if ($this->precioMax !== '') {
            $query->where('precio', '<=', (float) $this->precioMax);
        }

        if ($this->orden === 'precio_asc') {
            $query->reorder()->orderBy('precio', 'asc');
        } elseif ($this->orden === 'precio_desc') {
            $query->reorder()->orderBy('precio', 'desc');
        }

        // ── Cada subclase añade sus filtros específicos ──────────────────────
        $this->applyExtraFilters($query);

        $total           = $query->count();
        $products        = $query->take($this->perPage)->get();
        $this->hasMore   = $total > $products->count();

        return view($this->viewName(), compact('products', 'categoryOpciones', 'total'));
    }

    /** Subclases sobreescriben este método para añadir filtros propios. */
    protected function applyExtraFilters(Builder $query): void {}

    /** Subclases devuelven su propia vista Blade. */
    abstract protected function viewName(): string;
}
