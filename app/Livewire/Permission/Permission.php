<?php

namespace App\Livewire\Permission;

use Illuminate\Support\Facades\Auth;

trait Permission
{
    protected function user()
    {
        return Auth::user();
    }

    protected function permission($permission)
    {
        abort_unless($this->user() && $this->user()->can($permission), 403);
    }

    protected function permissionAny($permissions = [])
    {
        abort_unless($this->user() && $this->user()->canAny($permissions), 403);
    }
}
