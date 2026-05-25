<?php

namespace App\Livewire\Admin;

use App\Models\DailyMessage;
use App\Models\Location;
use App\Models\Product;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

/**
 * Componente Livewire que contiene todo el contenido dinámico del dashboard.
 *
 * El auto-refresco cada 5 s se controla desde la vista mediante wire:poll.5000ms
 * en el div raíz del blade.
 */
class DashboardContent extends Component
{
    public function mount(): void
    {
        if (!DailyMessage::whereDate('date', today())->exists()) {
            Artisan::call('app:generate-daily-message');
        }
    }

    public function render()
    {
        $stats = DB::selectOne('
            SELECT
                COUNT(*)                                              AS total,
                SUM(CASE WHEN estado = "activo" THEN 1 ELSE 0 END)    AS active,
                SUM(CASE WHEN estado = "reservado" THEN 1 ELSE 0 END) AS reserved,
                SUM(CASE WHEN estado = "vendido" THEN 1 ELSE 0 END)   AS sold,
                SUM(CASE WHEN estado = "inactivo" THEN 1 ELSE 0 END)  AS inactive,
                COUNT(DISTINCT category_id)                           AS categories
            FROM products
        ');

        $totalProducts    = (int) $stats->total;
        $activeProducts   = (int) $stats->active;
        $reservedProducts = (int) $stats->reserved;
        $soldProducts     = (int) $stats->sold;
        $inactiveProducts = (int) $stats->inactive;
        $categoriesCount  = (int) $stats->categories;

        $recentProducts = Product::with('category.parent.parent.parent.parent')
            ->select('id', 'slug', 'nombre', 'category_id', 'precio', 'estado', 'created_at')
            ->latest()
            ->take(5)
            ->get();

        $usersByLocation = Location::withCount('users')
            ->having('users_count', '>', 0)
            ->orderByDesc('users_count')
            ->take(10)
            ->get();

        $dailyMessage = DailyMessage::whereDate('date', today())->first();

        return view('livewire.admin.dashboard-content', [
            'message'            => $dailyMessage?->message,
            'totalProducts'      => $totalProducts,
            'activeProducts'     => $activeProducts,
            'reservedProducts'   => $reservedProducts,
            'soldProducts'       => $soldProducts,
            'inactiveProducts'   => $inactiveProducts,
            'categoriesCount'    => $categoriesCount,
            'recentProducts'     => $recentProducts,
            'usersByLocation'    => $usersByLocation,
        ]);
    }
}
