<?php

namespace App\Livewire\Pages;

use App\Livewire\Permission\Permission;
use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\Stakeholder;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class BankAccountController extends Component
{
    use Permission;

    public $items = [];
    public $stakeholders = [];
    public $banks = [];
    public $limite = 10;
    public $total_item = 0;

    public $id;
    public $stakeholder;
    public $bank;
    public $branch;
    public $routing;
    public $account;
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
        $this->stakeholders = Stakeholder::select('id', 'name')->get();
        $this->banks = Bank::select('id', 'name')->get();

        $query = BankAccount::with(['stakeholder', 'bank'])->when($this->src, function ($q) {
            $q->where('id', 'like', '%' . $this->src . '%')
                ->orWhereHas('stakeholder', function ($q2) {
                    $q2->where('name', 'like', '%' . $this->src . '%');
                })
                ->orWhereHas('bank', function ($q2) {
                    $q2->where('name', 'like', '%' . $this->src . '%');
                });
        });

        $this->items = $query->take($this->limite)->get();
        $this->total_item = $query->count();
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
        $this->permission('bank store');

        $this->validate([
            'stakeholder' => 'required|integer|exists:stakeholders,id',
            'bank' => 'required|integer|exists:banks,id',
            'account' => 'required|integer|unique:bank_accounts,account_number',
            'branch' => 'required|string',
            'routing' => 'required|integer',
        ]);

        BankAccount::create([
            'stakeholder_id' => $this->stakeholder,
            'bank_id' => $this->bank,
            'branch' => $this->branch,
            'routing_number' => $this->routing,
            'account_number' => $this->account,
            'reference_id' => Auth::user()->id,
        ]);

        $this->getData();
        $this->resetForm();

        $this->dispatch('close-modal', id: 'bank');
        flash()->success('Bank account created successfully!');
    }

    public function resetForm()
    {
        $this->stakeholder = null;
        $this->bank = null;
        $this->branch = null;
        $this->routing = null;
        $this->account = null;

        $this->isUpdated = false;
        $this->isDisabled = false;
        $this->isButton = true;
    }

    public function show($id)
    {
        $this->permission('bank view');

        $bank = BankAccount::find($id);
        $this->id = $bank->id;
        $this->stakeholder = $bank->stakeholder_id;
        $this->bank = $bank->bank_id;
        $this->branch = $bank->branch;
        $this->routing = $bank->routing_number;
        $this->account = $bank->account_number;

        $this->isDisabled = true;
        $this->isButton = false;
        $this->dispatch('open-modal', id: 'bankAccount');
    }

    public function edit($id)
    {
        $this->permission('bank edit');

        $bank = BankAccount::find($id);
        $this->id = $bank->id;
        $this->stakeholder = $bank->stakeholder_id;
        $this->bank = $bank->bank_id;
        $this->branch = $bank->branch;
        $this->routing = $bank->routing_number;
        $this->account = $bank->account_number;
        $this->isUpdated = true;
        $this->isDisabled = false;
        $this->isButton = true;

        $this->dispatch('open-modal', id: 'bankAccount');
        $this->dispatch('focus-input', id: 'stakeholder');
    }

    public function update()
    {
        $this->permission('bank update');

        $this->validate([
            'stakeholder' => 'required|integer|exists:stakeholders,id',
            'bank' => 'required|integer|exists:banks,id',
            'account' => 'required|integer|unique:bank_accounts,account_number,' . $this->id,
            'branch' => 'required|string',
            'routing' => 'required|integer',
        ]);

        BankAccount::find($this->id)->update([
            'stakeholder_id' => $this->stakeholder,
            'bank_id' => $this->bank,
            'branch' => $this->branch,
            'routing_number' => $this->routing,
            'account_number' => $this->account,
            'reference_id' => Auth::user()->id,
        ]);

        $this->getData();
        $this->resetForm();

        $this->dispatch('close-modal', id: 'bankAccount');
        flash()->success('Bank account updated successfully!');
    }

    public function delete($id)
    {
        $this->permission('bank delete');

        BankAccount::find($id)->delete();
        $this->getData();
        flash()->success('Bank account deleted successfully!');
    }

    public function copy($id)
    {
        $bank = BankAccount::find($id);
        $copyText = implode("\n", [
            'Name: ' . $bank->stakeholder->name,
            'Bank: ' . $bank->bank->name,
            'Account: ' . $bank->account_number,
            'Branch: ' . $bank->branch,
            'Routing: ' . $bank->routing_number,
        ]);

        $this->dispatch('copy-to-clipboard', text: $copyText);
    }

    public function render()
    {
        return view('livewire.pages.account.account')->layout('layouts.app')->title('Bank Details');
    }
}
