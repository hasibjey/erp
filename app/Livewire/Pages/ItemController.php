<?php

namespace App\Livewire\Pages;

use App\Livewire\Permission\Permission;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ItemController extends Component
{
    use Permission;
    
    public $items = [];
    public $limite = 10;
    public $total_item = 0;

    public $id;
    public $name;
    public $type;
    public $unit;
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
        $query = Item::where('name', 'like', '%' . $this->src . '%');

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
        $this->name = '';
        $this->type = '';
        $this->unit = '';
        $this->src = '';
        $this->isUpdated = false;
        $this->isDisabled = false;
        $this->isButton = true;
    }

    public function store()
    {
        $this->Permission('item store');

        $this->validate([
            'name' => ['required', 'string', 'unique:items,id'],
            'type' => ['required', 'string',],
            'unit' => ['required', 'string',],
        ]);

        Item::create([
            'name' => $this->name,
            'type' => $this->type,
            'unit' => $this->unit,
            'reference_id' => Auth::user()->id
        ]);

        $this->resetForm();
        $this->getData();

        flash()->success('Item created successfully!');
    }

    public function edit($id)
    {
        $this->Permission('item edit');

        $query = Item::findOrFail($id);
        $this->id = $id;
        $this->name = $query->name;
        $this->type = $query->type;
        $this->unit = $query->unit;
        $this->isUpdated = true;
        $this->isDisabled = true;
        $this->isButton = false;
    }

    public function update()
    {
        $this->Permission('item update');

        $this->validate([
            'name' => ['required', 'string', 'unique:items,id,' . $this->id],
            'type' => ['required', 'string',],
            'unit' => ['required', 'string',],
        ]);

        Item::findOrFail($this->id)->update([
            'name' => $this->name,
            'type' => $this->type,
            'unit' => $this->unit,
            'reference_id' => Auth::user()->id
        ]);

        $this->resetForm();
        $this->getData();

        flash()->success('Item updated successfully!');
    }

    public function delete($id)
    {
        $this->Permission('item delete');

        Item::findOrFail($id)->delete();
        $this->getData();
        flash()->success('Item deleted successfully!');
    }

    public function render()
    {
        return view('livewire.pages.item.item')->layout('layouts.app')->title('Items');
    }
}
