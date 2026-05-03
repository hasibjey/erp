<?php

namespace App\Livewire\Pages;

use App\Livewire\Permission\Permission;
use App\Models\Bank;
use Livewire\Component;

class BankController extends Component
{
    use Permission;

    public $items = [];
    public $limite = 10;
    public $total_item = 0;

    public $id;
    public $name;
    public $shortName;
    public $src;

    public $isUpdated = false;
    public $isDisabled = false;
    public $isButton = true;

    public function mount()
    {
        $this->getData();
    }

    public function getData()
    {
        $query = Bank::where('name', 'like', '%' . $this->src . '%');

        $this->total_item = $query->count();
        $this->items = $query->take($this->limite)->get();
    }

    public function loadMore()
    {
        $this->limite += 10;
        $this->getData();
    }


    public function updatedSrc()
    {
        $this->getData();
    }

    public function store()
    {
        $this->permission('bankname store');

        $this->validate([
            'name' => 'required',
            'shortName' => 'required',
        ]);

        Bank::create([
            'name' => $this->name,
            'short_name' => $this->shortName,
        ]);

        $this->resetForm();
        $this->getData();
        flash()->success('Bank created successfully!');
    }

    public function resetForm()
    {
        $this->id = null;
        $this->name = null;
        $this->shortName = null;

        $this->isUpdated = false;
        $this->isDisabled = false;
        $this->isButton = true;
    }

    public function show($id)
    {
        $this->permission('bankname view');

        $bank = Bank::findOrFail($id);
        $this->id = $bank->id;
        $this->name = $bank->name;
        $this->shortName = $bank->short_name;


        $this->isDisabled = true;
        $this->isButton = false;
        $this->dispatch('open-modal', id: 'bank');
    }

    public function edit($id)
    {
        $this->permission('bankname edit');

        $this->resetForm();
        
        $bank = Bank::findOrFail($id);
        $this->id = $bank->id;
        $this->name = $bank->name;
        $this->shortName = $bank->short_name;
        $this->isUpdated = true;
        $this->isDisabled = false;
        $this->isButton = true;

        $this->dispatch('open-modal', id: 'bank');
        $this->dispatch('focus-input', id: 'name');
    }

    public function update()
    {
        $this->permission('bankname update');

        $this->validate([
            'name' => 'required',
            'shortName' => 'required',
        ]);

        Bank::find($this->id)->update([
            'name' => $this->name,
            'short_name' => $this->shortName,
        ]);

        $this->resetForm();
        $this->getData();
        flash()->success('Bank updated successfully!');
    }

    public function delete($id)
    {
        $this->permission('bankname delete');

        Bank::find($id)->delete();
        $this->getData();
        flash()->success('Bank deleted successfully!');
    }

    public function render()
    {
        $this->permission('bankname view');

        return view('livewire.pages.bank.bank')->layout('layouts.app')->title('Banks');
    }
}
