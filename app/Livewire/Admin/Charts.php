<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Location;
use App\Models\Product;
use App\Services\CategoryStats;
use Livewire\Component;

/**
 * Genera los datos de gráficos y estadísticas de productos por categoría raíz para el panel de administración.
 */
class Charts extends Component
{
    public function render()
    {
        $rootCategories = Category::whereNull('parent_id')->orderBy('name')->get();

        $rootOf             = CategoryStats::rootOf();
        $productsByCategory = CategoryStats::productsByCategory($rootOf);

        $statsByCategory = [];
        foreach ($rootCategories as $root) {
            $statsByCategory[$root->name] = [
                'total' => 0,
                'activo' => 0,
                'reservado' => 0,
                'vendido' => 0,
                'inactivo' => 0,
            ];
        }

        $productCounts = Product::selectRaw('category_id, estado, COUNT(*) as total')
            ->groupBy('category_id', 'estado')
            ->get();

        foreach ($productCounts as $row) {
            $rootName = $rootOf[$row->category_id] ?? null;
            if ($rootName && isset($statsByCategory[$rootName])) {
                $statsByCategory[$rootName]['total'] += $row->total;
                $statsByCategory[$rootName][$row->estado] = ($statsByCategory[$rootName][$row->estado] ?? 0) + $row->total;
            }
        }

        $usersByLocation = Location::withCount('users')
            ->having('users_count', '>', 0)
            ->orderByDesc('users_count')
            ->get();

        return view('livewire.admin.charts', [
            'chartLabels'      => $productsByCategory->keys(),
            'chartValues'      => $productsByCategory->values(),
            'statsByCategory'  => collect($statsByCategory)->sortByDesc('total'),
            'usersByLocation'  => $usersByLocation,
        ])->layout('layouts.app');
    }
}
