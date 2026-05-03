<?php

namespace App\Livewire\Pages;

use App\Models\Designation;
use App\Models\Employee;
use App\Models\Phone;
use App\Models\Stakeholder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use App\Livewire\Permission\Permission;

class EmployeeController extends Component
{
    use Permission;

    public $items = [];
    public $limite = 10;
    public $total_item = 0;
    public $designations = [];

    public $id;
    public $name;
    public $phone;
    public $contact_role;
    public $address;
    public $nid;
    public $designation;
    public $reference_person;
    public $joining_date;
    public $leaving_date;
    public $salary;
    public $salary_type;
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
        $query = Stakeholder::with(['reference', 'phones', 'company'])->where('type', 'employee')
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

        $this->designations = Designation::orderBy('name', 'ASC')->get();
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
        $this->permission('employee store');

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^01[0-9]{9}$/', 'unique:phones,number'],
            'contact_role' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'nid' => ['required', 'string', 'max:255'],
            'designation' => ['required', 'max:255'],
            'reference_person' => ['required', 'string', 'max:255'],
            'joining_date' => ['required', 'date'],
            'salary' => ['required', 'numeric'],
            'salary_type' => ['required', 'string', 'max:255'],
        ]);

        DB::beginTransaction();

        try {
            $stakeholder = Stakeholder::create([
                'type' => 'employee',
                'name' => $this->name,
                'address' => $this->address,
                'amount' => $this->salary,
                'reference_id' => Auth::user()->id
            ]);

            Phone::create([
                'stakeholder_id' => $stakeholder->id,
                'number' => $this->phone,
                'notes' => $this->contact_role
            ]);

            Employee::create([
                'stakeholder_id' => $stakeholder->id,
                'nid' => $this->nid,
                'designation_id' => $this->designation,
                'reference_person' => $this->reference_person,
                'joining_date' => $this->joining_date,
                'leaving_date' => $this->leaving_date,
                'salary_type' => $this->salary_type,
            ]);

            DB::commit();

            $this->resetForm();
            $this->getData();
            $this->dispatch('close-modal', id: 'employee');
            flash()->success('Employee created successfully!');
        } catch (\Exception $e) {
            dd($e);
            DB::rollBack();
            flash()->error('Something went wrong!');
        }

    }

    public function view($id)
    {
        $this->permission('employee edit');

        $employee = Stakeholder::with(['phones', 'employee'])->findOrFail($id);

        $this->id = $employee->id;
        $this->name = $employee->name;
        $this->phone = $employee->phones[0]->number;
        $this->contact_role = $employee->phones[0]->notes;
        $this->address = $employee->address;
        $this->nid = $employee->employee->nid;
        $this->designation = $employee->employee->designation_id;
        $this->reference_person = $employee->employee->reference_person;
        $this->joining_date = $employee->employee->joining_date;
        $this->leaving_date = $employee->employee->leaving_date;
        $this->salary = $employee->amount;
        $this->salary_type = $employee->employee->salary_type;
        $this->isUpdated = false;
        $this->isDisabled = true;
        $this->isButton = false;

        $this->dispatch('open-modal', id: 'employee');
    }

    public function edit($id)
    {
        $this->permission('employee edit');

        $employee = Stakeholder::with(['phones', 'employee'])->findOrFail($id);

        $this->id = $employee->id;
        $this->name = $employee->name;
        $this->phone = $employee->phones[0]->number;
        $this->contact_role = $employee->phones[0]->notes;
        $this->address = $employee->address;
        $this->nid = $employee->employee->nid;
        $this->designation = $employee->employee->designation_id;
        $this->reference_person = $employee->employee->reference_person;
        $this->joining_date = $employee->employee->joining_date;
        $this->leaving_date = $employee->employee->leaving_date;
        $this->salary = $employee->amount;
        $this->salary_type = $employee->employee->salary_type;
        $this->isUpdated = true;
        $this->isDisabled = false;
        $this->isButton = true;

        $this->dispatch('open-modal', id: 'employee');
        $this->dispatch('focus-input', id: 'name');
    }

    public function update()
    {
        $this->permission('employee update');

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^01[0-9]{9}$/', 'unique:phones,number,' . $this->id],
            'contact_role' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'nid' => ['required', 'string', 'max:255'],
            'designation' => ['required', 'max:255'],
            'reference_person' => ['required', 'string', 'max:255'],
            'joining_date' => ['required', 'date'],
            'salary' => ['required', 'numeric'],
            'salary_type' => ['required', 'string', 'max:255'],
        ]);

        DB::beginTransaction();

        try {
            $stakeholder = Stakeholder::findOrFail($this->id);
            $stakeholder->name = $this->name;
            $stakeholder->address = $this->address;
            $stakeholder->amount = $this->salary;
            $stakeholder->save();

            $phone = Phone::where('stakeholder_id', $stakeholder->id)->first();
            $phone->number = $this->phone;
            $phone->notes = $this->contact_role;
            $phone->save();

            $employee = Employee::where('stakeholder_id', $stakeholder->id)->first();
            $employee->nid = $this->nid;
            $employee->designation_id = $this->designation;
            $employee->reference_person = $this->reference_person;
            $employee->joining_date = $this->joining_date;
            $employee->leaving_date = $this->leaving_date;
            $employee->salary_type = $this->salary_type;
            $employee->save();

            DB::commit();

            $this->resetForm();
            $this->getData();
            $this->dispatch('close-modal', id: 'employee');
            flash()->success('Employee updated successfully!');
        } catch (\Exception $e) {
            dd($e);
            DB::rollBack();
            flash()->error('Something went wrong!');
        }
    }

    public function status($id)
    {
        $this->permission('employee status');

        $employee = Stakeholder::findOrFail($id);
        $employee->status = !$employee->status;
        $employee->save();

        flash()->success('Status updated successfully!');
    }

    public function delete($id)
    {
        $this->permission('employee delete');

        $stakeholder = Stakeholder::findOrFail($id);
        $phone = Phone::where('stakeholder_id', $stakeholder->id)->first();
        $employee = Employee::where('stakeholder_id', $stakeholder->id)->first();

        $phone->delete();
        $employee->delete();
        $stakeholder->delete();

        flash()->success('Employee deleted successfully!');
    }


    public function render()
    {
        $this->permission('employee view');

        return view('livewire.pages.employees.employee')->layout('layouts.app')->title('Employees');
    }
}
