<?php

namespace App\Livewire\Auth;

use Livewire\Component;

class DashboardController extends Component
{
    public function render()
    {
        return view('livewire.auth.dashboard')->layout('layouts.app')->title('Dashboard');
    }
}
