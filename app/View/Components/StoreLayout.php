<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Layout de la tienda pública visible para todos los usuarios.
 */
class StoreLayout extends Component
{
    public function render(): View
    {
        return view('layouts.store');
    }
}
