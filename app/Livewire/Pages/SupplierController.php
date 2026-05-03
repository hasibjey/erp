<?php

namespace App\Livewire\Pages;

use Livewire\Component;
use App\Livewire\Permission\Permission;
use App\Models\Company;
use App\Models\Phone;
use App\Models\Stakeholder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SupplierController extends Component
{
    use Permission;

    public $items = [];
    public $limite = 10;
    public $total_item = 0;

    public $id;
    public $name;
    public $phone;
    public $contact_role;
    public $address;
    public $company;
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
        $query = Stakeholder::with(['reference', 'phones', 'company'])->where('type', 'supplier')
            ->when($this->src, function ($q) {
                $q->where('id', 'like', '%' . $this->src . '%')
                    ->orWhere('phone', 'like', '%' . $this->src . '%')
                    ->orWhereHas('phones', function ($q2) {
                        $q2->where('number', 'like', '%' . $this->src . '%');
                    })
                    ->orWhereHas('reference', function ($q2) {
                        $q2->where('name', 'like', '%' . $this->src . '%');
                    });
            });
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
        $this->phone = '';
        $this->contact_role = '';
        $this->address = '';
        $this->src = '';
        $this->isUpdated = false;
        $this->isDisabled = false;
        $this->isButton = true;
    }

    public function store()
    {
        $this->permission('supplier store');

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^01[0-9]{9}$/', 'unique:phones,number'],
            'contact_role' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
        ]);

        DB::beginTransaction();

        try {
            $stakeholder = Stakeholder::create([
                'type' => 'supplier',
                'name' => $this->name,
                'address' => $this->address,
                'reference_id' => Auth::user()->id
            ]);

            Phone::create([
                'stakeholder_id' => $stakeholder->id,
                'number' => $this->phone,
                'notes' => $this->contact_role
            ]);

            Company::create([
                'stakeholder_id' => $stakeholder->id,
                'name' => $this->company
            ]);

            DB::commit();
            $this->resetForm();
            $this->getData();
            $this->dispatch('close-modal', id: 'supplier');
            flash()->success('Supplier created successfully!');
        } catch (\Throwable $th) {
            DB::rollBack();
            flash()->error('Supplier creation failed!');
        }
    }

    public function view($id)
    {
        $this->permission('supplier edit');

        $stakeholder = Stakeholder::findOrFail($id);
        $this->id = $stakeholder->id;
        $this->name = $stakeholder->name;
        $this->phone = $stakeholder->phones->first()->number;
        $this->contact_role = $stakeholder->phones->first()->notes;
        $this->address = $stakeholder->address;
        $this->company = $stakeholder->company?->name;

        $this->isDisabled = true;
        $this->isUpdated = true;
        $this->isButton = false;

        $this->dispatch('open-modal', id: 'supplier');
    }

    public function edit($id)
    {
        $this->permission('supplier edit');

        $stakeholder = Stakeholder::findOrFail($id);
        $this->id = $stakeholder->id;
        $this->name = $stakeholder->name;
        $this->phone = $stakeholder->phones->first()->number;
        $this->contact_role = $stakeholder->phones->first()->notes;
        $this->address = $stakeholder->address;
        $this->company = $stakeholder->company?->name;

        $this->isDisabled = false;
        $this->isUpdated = true;
        $this->isButton = true;

        $this->dispatch('open-modal', id: 'supplier');
        $this->dispatch('focus-input', id: 'name');
    }

    public function update()
    {
        $this->permission('supplier update');

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^01[0-9]{9}$/', 'unique:phones,number,' . $this->id],
            'contact_role' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
        ]);

        DB::beginTransaction();

        try {
            $stakeholder = Stakeholder::findOrFail($this->id);
            $stakeholder->name = $this->name;
            $stakeholder->address = $this->address;
            $stakeholder->save();

            $phone = Phone::where('stakeholder_id', $stakeholder->id)->first();
            $phone->number = $this->phone;
            $phone->notes = $this->contact_role;
            $phone->save();

            Company::updateOrCreate(
                ['stakeholder_id' => $stakeholder->id],
                ['name' => $this->company]
            );

            DB::commit();
            $this->resetForm();
            $this->getData();
            $this->dispatch('close-modal', id: 'supplier');
            flash()->success('Supplier updated successfully!');
        } catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            flash()->error('Supplier update failed!');
        }
    }

    public function status($id)
    {
        $this->permission('supplier status');

        $stakeholder = Stakeholder::findOrFail($id);
        $stakeholder->status = !$stakeholder->status;
        $stakeholder->save();

        flash()->success('Status updated successfully!');
    }

    public function delete($id)
    {
        $this->permission('supplier delete');

        $stakeholder = Stakeholder::findOrFail($id);
        $phone = Phone::where('stakeholder_id', $stakeholder->id)->first();
        $company = Company::where('stakeholder_id', $stakeholder->id)->first();

        $company->delete();
        $phone->delete();
        $stakeholder->delete();

        flash()->success('Supplier deleted successfully!');
    }

    public function render()
    {
        $this->permission('supplier view');
        return view('livewire.pages.suppliers.supplier')->layout('layouts.app')->title('Suppliers');
    }
}
