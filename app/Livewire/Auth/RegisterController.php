<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Spatie\Permission\Models\Role;
use App\Livewire\Permission\Permission;

use function Flasher\Prime\flash;

class RegisterController extends Component
{
    public $limit = 10;
    public $admins = [];
    public $roles = [];
    public $roleSelected = '';
    public $total = 0;
    public $id = '';
    public $name = '';
    public $email = '';
    public $isUpdate = false;
    public $src = '';

    use Permission;



    public function mount()
    {
        $this->permission('admin view');
        $this->roles = Role::all();
    }

    public function loadMore()
    {
        $this->limit += 10;
        $this->getData();
    }

    public function getData()
    {
        $query = User::when($this->src, function ($q) {
                $q->where(function ($q2) {
                    $q2->where('name', 'like', '%' . $this->src . '%')
                        ->orWhere('email', 'like', '%' . $this->src . '%');
                });
            })
            ->latest();

        $this->total = $query->count();

        $this->admins = $query->take($this->limit)->get();
    }

    public function store()
    {
        $this->permission('admin store');

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'roleSelected' => ['required',  'exists:roles,name'],
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make('password'),
            'created_at' => now(),
        ]);

        $user->assignRole($this->roleSelected);

        $this->resetForm();

        flash()->success('Admin created successfully!');
    }

    public function resetForm()
    {
        $this->name = '';
        $this->email = '';
        $this->roleSelected = '';
        $this->isUpdate = false;
    }

    public function edit($id)
    {
        $this->permission('admin edit');

        $admin = User::find($id);
        $this->id = $admin->id;
        $this->name = $admin->name;
        $this->email = $admin->email;
        $this->roleSelected = $admin->roles->first()->name ?? null;
        $this->isUpdate = true;
    }

    public function update()
    {
        $this->permission('admin update');

        $admin = User::find($this->id);
        $admin->name = $this->name;
        $admin->email = $this->email;
        $admin->save();

        $admin->roles()->detach();
        $admin->assignRole($this->roleSelected);

        $this->resetForm();

        flash()->success('Admin updated successfully!');
    }

    public function status($id)
    {
        $this->permission('admin status');
        $admin = User::find($id);
        $admin->active = !$admin->active;
        $admin->save();

        $this->resetForm();

        flash()->success('Status updated successfully!');
    }

    public function resetPassword($id)
    {
        $admin = User::find($id);
        $admin->password = Hash::make('password');
        $admin->save();

        flash()->success('Password reset successfully!');
    }

    public function render()
    {
        $this->getData();
        return view('livewire.auth.register')->layout('layouts.app')->title('Admin Register');
    }
}
