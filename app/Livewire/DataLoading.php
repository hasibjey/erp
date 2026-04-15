<?php

namespace App\Livewire;

use Livewire\Component;

class DataLoading extends Component
{
    public $current = 0;
    public $total = 0;

    public function loadMore()
    {
        $this->emitUp('loadMore'); // emit event to parent component
    }

    public function render()
    {
        return view('livewire.backend.data-loading');
    }
}
