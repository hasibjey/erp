<?php

namespace App\Livewire\Permission;

use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use App\Livewire\Permission\Permission as PermissionTrait;

use function Flasher\Prime\flash;

class PermissionController extends Component
{
    public $permissions = [];
    public $total = 0;
    public $id = '';
    public $name = '';
    public $guard_name = 'web';
    public $isUpdated = false;
    public $src = '';

    use PermissionTrait;


    public function mount()
    {
        $this->permission('permission view');
    }

    public function getData()
    {
        $query = Permission::orderBy('name', 'ASC')->when($this->src, function ($q) {
            $q->where('name', 'like', '%' . $this->src . '%');
        });
        $this->total = $query->count();
        $this->permissions = $query->get();
    }

    public function resetData()
    {
        $this->id = '';
        $this->name = '';
        $this->isUpdated = false;
    }

    public function save()
    {
        $this->permission('permission store');

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        Permission::create([
            'name' => Str::lower($this->name),
            'guard_name' => $this->guard_name,
        ]);

        $this->name = '';

        flash()->success('Permission created successfully!');
    }

    public function store()
    {
        $this->permission('permission store');

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $crud = ['view', 'form', 'create', 'edit', 'update', 'delete'];

        foreach ($crud as $key => $value) {
            Permission::create([
                'name' => Str::lower($this->name .' '. $value),
                'guard_name' => $this->guard_name,
            ]);
        }

        $this->name = '';

        flash()->success('Permission created successfully!');
    }

    public function edit($id)
    {
        $this->permission('permission edit');

        $permission = Permission::find($id);
        if ($permission) {
            $this->id = $id;
            $this->name = $permission->name;
            $this->isUpdated = true;
        }
    }

    public function update()
    {
        $this->permission('permission update');

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $permission = Permission::find($this->id);
        if ($permission) {
            $permission->name = $this->name;
            $permission->save();

            $this->name = '';
            $this->id = '';
            flash()->success('Permission updated successfully!');
        }
    }

    public function delete($id)
    {
        $this->permission('permission delete');
        
        Permission::findOrFail($id)->delete();

        flash()->success('Permission deleted successfuly!');
    }

    public function render()
    {
        $this->getData();
        return view('livewire.permission.permission')->layout('layouts.app')->title('Permissions ');
    }
}
