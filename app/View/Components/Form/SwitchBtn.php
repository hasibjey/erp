<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SwitchBtn extends Component
{
    public $label;
    public $name;
    public $value;
    public $type;
    public $placeholder;
    public $required;
    public $disabled;
    public $autofocus;
    public $readonly;
    public $min;
    public $max;
    public $iconRight;
    public $iconLeft;
    public $iconCenter;
    public $class;
    public $arributes = [];
    public $id;
    public $autocomplete;
    public $checked = false;
    public $formGroup = true;
    public $error = true;

    /**
     * Create a new component instance.
     */
    public function __construct(
        $label = null,
        $name = null,
        $value = null,
        $type = 'text',
        $placeholder = null,
        $required = null,
        $disabled = null,
        $autofocus = null,
        $readonly = null,
        $min = null,
        $max = null,
        $iconRight = null,
        $iconLeft = null,
        $iconCenter = null,
        $class = null,
        $arributes = null,
        $id = null,
        $autocomplete = null,
        $checked = null,
        $error = true,
        $formGroup = true
    ) {
        $this->label = $label;
        $this->name = $name;
        $this->value = $value;
        $this->type = $type;
        $this->placeholder = $placeholder;
        $this->required = $required;
        $this->disabled = $disabled;
        $this->autofocus = $autofocus;
        $this->readonly = $readonly;
        $this->min = $min;
        $this->max = $max;
        $this->iconRight = $iconRight;
        $this->iconLeft = $iconLeft;
        $this->iconCenter = $iconCenter;
        $this->class = $class;
        $this->arributes = $arributes;
        $this->id = $id;
        $this->autocomplete = $autocomplete;
        $this->checked = $checked;
        $this->error = $error;
        $this->formGroup = $formGroup;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.switch-btn');
    }
}
