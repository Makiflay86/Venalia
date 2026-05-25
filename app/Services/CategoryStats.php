<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Collection;

class CategoryStats
{
    /**
     * Returns a map of category_id → root category name for every category.
     *
     * @return array<int, string>
     */
    public static function rootOf(): array
    {
        $allCats = Category::all(['id', 'parent_id', 'name'])->keyBy('id');
        $rootOf  = [];
        foreach ($allCats as $cat) {
            $current = $cat;
            while ($current->parent_id !== null && isset($allCats[$current->parent_id])) {
                $current = $allCats[$current->parent_id];
            }
            $rootOf[$cat->id] = $current->name;
        }
        return $rootOf;
    }

    /**
     * Returns total product count per root category, sorted by key.
     *
     * @param  array<int, string>  $rootOf
     */
    public static function productsByCategory(array $rootOf): Collection
    {
        return Product::selectRaw('category_id, COUNT(*) as total')
            ->groupBy('category_id')
            ->get()
            ->groupBy(fn ($row) => $rootOf[$row->category_id] ?? '—')
            ->map(fn ($group) => $group->sum('total'))
            ->sortKeys();
    }
}
