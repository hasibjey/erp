<?php

namespace App\Livewire\Pages;

use App\Livewire\Permission\Permission;
use App\Models\Phone;
use App\Models\Stakeholder;
use Livewire\Component;

class PhoneController extends Component
{
    use Permission;

    public $items = [];
    public $stakeholders = [];
    public $limite = 10;
    public $total_item = 0;

    public $id;
    public $stakeholder;
    public $number;
    public $contact_role;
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
        $query = Stakeholder::with('phones')->select('id', 'name')->when($this->src, function ($q) {
            $q->where('number', 'like', '%' . $this->src . '%');
        });
        $this->total_item = $query->count();
        $this->items = $query->take($this->limite)->get();

        $this->stakeholders = Stakeholder::select('id', 'name')->get();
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
        $this->stakeholder = '';
        $this->number = '';
        $this->contact_role = '';
        $this->isUpdated = false;
        $this->isDisabled = false;
        $this->isButton = true;
    }

    public function store()
    {
        $this->permission('phone store');

        $this->validate([
            'stakeholder' => ['required', 'exists:stakeholders,id'],
            'number' => ['required', 'string', 'regex:/^01[0-9]{9}$/', 'unique:phones,number'],
            'contact_role' => ['required', 'string'],
        ]);

        Phone::create([
            'stakeholder_id' => $this->stakeholder,
            'number' => $this->number,
            'notes' => $this->contact_role,
        ]);

        $this->resetForm();
        $this->getData();
        flash()->success('Phone added successfully!');
    }

    public function view($id)
    {
        $this->permission('phone view');
        
        $phone = Phone::findOrFail($id);
        $this->id = $phone->id;
        $this->stakeholder = $phone->stakeholder_id;
        $this->number = $phone->number;
        $this->contact_role = $phone->notes;
        $this->isUpdated = false;
        $this->isDisabled = true;
        $this->isButton = false;
    }

    public function edit($id)
    {
        $this->permission('phone edit');

        $phone = Phone::findOrFail($id);
        $this->id = $phone->id;
        $this->stakeholder = $phone->stakeholder_id;
        $this->number = $phone->number;
        $this->contact_role = $phone->notes;
        $this->isUpdated = true;
        $this->isDisabled = false;
        $this->isButton = false;

        $this->dispatch('focus-input', id: 'stakeholder');
    }

    public function update()
    {
        $this->permission('phone update');

        $this->validate([
            'stakeholder' => ['required', 'exists:stakeholders,id'],
            'number' => ['required', 'string', 'regex:/^01[0-9]{9}$/', 'unique:phones,number,' . $this->id],
            'contact_role' => ['required', 'string'],
        ]);

        $phone = Phone::findOrFail($this->id);
        $phone->stakeholder_id = $this->stakeholder;
        $phone->number = $this->number;
        $phone->notes = $this->contact_role;
        $phone->save();

        $this->resetForm();
        $this->getData();
        flash()->success('Phone updated successfully!');
    }

    public function delete($id)
    {
        $phone = Phone::findOrFail($id);
        $phone->delete();
        $this->getData();
        flash()->success('Phone deleted successfully!');
    }


    public function render()
    {
        return view('livewire.pages.phone.phone')->layout('layouts.app')->title('Phone');
    }
}
