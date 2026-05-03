<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Loading extends Component
{
    public int $count;
    public int $total;
    /**
     * Create a new component instance.
     */
    public function __construct($count = 0, $total = 0)
    {
        $this->count = $count;
        $this->total = $total;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.loading');
    }
}
