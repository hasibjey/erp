<?php

namespace App\Livewire\Layout;

use Livewire\Component;

class ContentHeader extends Component
{
    public $title = '';
    public $bredcrumbs = [];


    public function render()
    {
        return view('livewire.layout.content-header');
    }
}
