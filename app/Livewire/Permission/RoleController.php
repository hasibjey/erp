<?php

namespace App\Livewire\Permission;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Livewire\Permission\Permission as PermissionTrait;


class RoleController extends Component
{
    public $items = [];
    public $permissions = [];
    public $permission = [];
    public $limite = 10;
    public $total_item = 0;

    public $id = '';
    public $name = '';
    public $guard_name = 'web';
    public $src = '';
    public $updatePermissions = [];

    public $selectAll = false;
    public $isUpdated = false;

    use PermissionTrait;


    public function mount()
    {
        $this->getData();
        $this->getPermission();
    }

    public function getPermission()
    {
        $this->permissions = Permission::all();
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->permission = collect($this->permissions)->pluck('name')->toArray();
        } else {
            $this->permission = [];
        }
    }

    public function updatedPermission()
    {
        if (count($this->permission) == count($this->permissions)) {
            $this->selectAll = true;
        } else {
            $this->selectAll = false;
        }
    }

    public function getData()
    {
        $query = Role::orderBy('name', 'ASC')->when($this->src, function ($q) {
            $q->where('name', 'like', '%' . $this->src . '%');
        });

        $this->total_item = $query->count();
        $this->items = $query->take($this->limite)->get();
    }

    public function store()
    {
        $this->permission('role store');

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'permission' => ['required', 'array', 'min:1'],
        ]);

        $role = Role::create([
            'name' => Str::lower($this->name),
            'guard_name' => $this->guard_name,
        ]);

        $role->syncPermissions($this->permission);

        $this->reset(['name', 'permission', 'selectAll']);

        flash()->success('Role created successfully!');
    }

    public function edit($id)
    {
        $this->permission('role edit');

        $role = Role::find($id);
        $this->id = $role->id;
        $this->name = $role->name;
        $this->permission = $role->permissions->pluck('name')->toArray();
        $this->isUpdated = true;

        $this->dispatch('focus-input', id: 'name');
    }

    public function update()
    {
        $this->permission('role update');

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'permission' => ['required', 'array', 'min:1'],
        ]);

        $role = Role::find($this->id);
        $role->name = Str::lower($this->name);
        $role->save();

        $role->syncPermissions($this->permission);

        $this->name = '';
        $this->permission = [];
        $this->isUpdated = false;
        flash()->success('Role updated successfully!');
    }

    public function delete($id)
    {
        $this->permission('role delete');

        Role::findOrFail($id)->delete();
        flash()->success('Role deleted successfuly!');
    }

    public function render()
    {
        $this->permission('role view');
        return view('livewire.permission.role')->layout('layouts.app')->title('Roles');
    }
}
