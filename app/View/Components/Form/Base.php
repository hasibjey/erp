<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Base extends Component
{
    public $type;
    public $title;
    public $action;
    public $attributes;
    public $isUpdated ;
    public $isDisabled;
    public $isButton;
    /**
     * Create a new component instance.
     */
    public function __construct( $type = null, $title = null, $action = null, $attributes = null, $isUpdated = null, $isDisabled = null, $isButton = true)
    {
        $this->type = $type;
        $this->title = $title;
        $this->action = $action;
        $this->attributes = $attributes;
        $this->isUpdated = $isUpdated;
        $this->isDisabled = $isDisabled;
        $this->isButton = $isButton;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.base');
    }
}
