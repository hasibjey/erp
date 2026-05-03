<?php

namespace App\Livewire\Pages;

use App\Models\Company;
use App\Models\Phone;
use App\Models\Stakeholder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;
use App\Livewire\Permission\Permission;

class CustomerController extends Component
{
    use Permission;

    public $items = [];
    public $limite = 10;
    public $total_item = 0;
    
    public $id = '';
    public $company = '';
    public $name = '';
    public $phone = '';
    public $contact_role = '';
    public $address = '';
    public $src = '';

    public $isUpdated = false;
    public $isDisabled = false;
    public $isButton = true;


    public function mount() 
    {
        $this->getData();
    }

    public function getData()
    {
        $query = Stakeholder::with(['reference', 'phones', 'company'])->where('type', 'customer')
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

    public function loadMore()
    {
        $this->limite += 10;
        $this->getData();
    }

    public function updatedSrc()
    {
        $this->limite = 10;
        $this->getData();
    }

    public function resetForm()
    {
        $this->id = '';
        $this->company = '';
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
        $this->permission('customer store');

        $this->validate([
            'company' => ['required', 'string', 'max:255', 'unique:companies,name'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^01[0-9]{9}$/', 'unique:phones,number'],
            'contact_role' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        DB::beginTransaction();

        try {
            $stakeholder = Stakeholder::create([
                'type' => 'customer',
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

            $this->dispatch('close-modal', id: 'customer');
    
            flash()->success('Customer created successfully!');
        } catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            flash()->error("Something went wrong!");
        }
    }

    public function view($id)
    {
        $this->permission('customer view');

        $customer = Stakeholder::findOrFail($id);
        
        $this->id = $customer->id;
        $this->name = $customer->name;
        $this->company = $customer->company?->name;
        $this->phone = $customer->phones[0]->number;
        $this->contact_role = $customer->phones[0]->notes;
        $this->address = $customer->address;
        $this->isUpdated = false;
        $this->isDisabled = true;
        $this->isButton = false;

        $this->dispatch('open-modal', id: 'customer');
    }

    public function edit($id)
    {
        $this->permission('customer edit');

        $customer = Stakeholder::findOrFail($id);
        
        $this->id = $customer->id;
        $this->name = $customer->name;
        $this->company = $customer->company?->name;
        $this->phone = $customer->phones[0]->number;
        $this->contact_role = $customer->phones[0]->notes;
        $this->address = $customer->address;
        $this->isUpdated = true;
        $this->isDisabled = false;
        $this->isButton = true;

        $this->dispatch('open-modal', id: 'customer');
    }

    public function update()
    {
        $this->permission('customer update');

        $this->validate([
            'company' => ['required', 'string', 'max:255', 'unique:companies,name,' . $this->id],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^01[0-9]{9}$/', 'unique:phones,number,' . $this->id],
            'contact_role' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        DB::beginTransaction();

        try {
            $customer = Stakeholder::findOrFail($this->id);
            $customer->name = $this->name;
            $customer->address = $this->address;
            $customer->save();

            $phone = Phone::where('stakeholder_id', $customer->id)->first();
            $phone->number = $this->phone;
            $phone->notes = $this->contact_role;
            $phone->save();

            Company::updateOrCreate(
                ['stakeholder_id' => $customer->id],
                ['name' => $this->company]
            );
            

            DB::commit();
            $this->dispatch('close-modal', id: 'customer');
            $this->resetForm();
            $this->getData();

    
            flash()->success('Customer updated successfully!');
        } catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            flash()->error("Something went wrong!");
        }
    }

    public function status($id)
    {
        $this->permission('customer status');

        $customer = Stakeholder::findOrFail($id);
        $customer->status = !$customer->status;
        $customer->save();

        flash()->success('Status updated successfully!');
    }


    public function delete($id)
    {
        $this->permission('customer delete');

        $customer = Stakeholder::findOrFail($id);
        $phone = Phone::where('stakeholder_id', $customer->id)->first();
        $company = Company::where('stakeholder_id', $customer->id)->first();

        $company->delete();
        $phone->delete();
        $customer->delete();

        flash()->success('Customer deleted successfully!');
    }

    public function render()
    {
        $this->permission('customer view');
        return view('livewire.pages.customers.customer')->layout('layouts.app')->title('Customers');
    }
}
