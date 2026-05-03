<?php

namespace App\Livewire\Pages;

use App\Models\Designation;
use Livewire\Component;
use App\Livewire\Permission\Permission;

class DesignationController extends Component
{
    use Permission;

    public $items = [];
    public $limite = 10;
    public $total_item = 0;

    public $id;
    public $designation;
    public $src;

    public $isUpdated = false;


    public function mount()
    {
        $this->getData();
    }

    public function getData()
    {
        $query = Designation::where('name', 'like', '%' . $this->src . '%');

        $this->total_item = $query->count();
        $this->items = $query->take($this->limite)->get();
    }

    public function updatedSrc()
    {
        $this->limite = 10;
        $this->getData();
    }

    public function loadMore()
    {
        $this->limite += 10;
        $this->getData();
    }

    public function resetForm()
    {
        $this->id = '';
        $this->designation = '';
        $this->src = '';
        $this->isUpdated = false;
    }

    public function store()
    {
        $this->permission('designation store');

        $this->validate([
            'designation' => ['required', 'string', 'max:255', 'unique:designations,name'],
        ]);

        Designation::create([
            'name' => $this->designation,
        ]);

        $this->resetForm();
        $this->getData();

        flash()->success('Designation created successfully!');
    }

    public function edit($id)
    {
        $this->permission('designation edit');

        $this->id = $id;
        $this->designation = Designation::findOrFail($id)->name;
        $this->isUpdated = true;

        $this->dispatch('focus-input', id: 'designation');
    }

    public function update()
    {
        $this->permission('designation update');

        $this->validate([
            'designation' => ['required', 'string', 'max:255', 'unique:designations,name,' . $this->id],
        ]);

        Designation::findOrFail($this->id)->update([
            'name' => $this->designation,
        ]);

        $this->resetForm();
        $this->getData();

        flash()->success('Designation updated successfully!');
    }

    public function delete($id)
    {
        $this->permission('designation delete');

        Designation::findOrFail($id)->delete();

        $this->getData();
        flash()->success('Designation deleted successfully!');
    }

    public function render()
    {
        $this->permission('designation view');

        return view('livewire.pages.designation.designation')->layout('layouts.app')->title('Designation');
    }
}
