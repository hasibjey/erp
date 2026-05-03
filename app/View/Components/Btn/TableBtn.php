<?php

namespace App\View\Components\Btn;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TableBtn extends Component
{
    public $icon;
    /**
     * Create a new component instance.
     */
    public function __construct($icon = null)
    {
        $this->icon = $icon;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.btn.table-btn');
    }
}
