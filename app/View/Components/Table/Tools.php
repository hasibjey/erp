<?php

namespace App\View\Components\Table;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Tools extends Component
{
    public $pagination = false;
    public $search = false;

    /**
     * Create a new component instance.
     */
    public function __construct($pagination = null, $search = null)
    {
        $this->pagination = $pagination;
        $this->search = $search;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.table.tools');
    }
}
