<?php

namespace App\Livewire\Pages;

use App\Models\Purchase;
use Livewire\Component;

class PurchaseItemController extends Component
{
    public $items = [];
    public $limite = 10;
    public $total_item = 0;
    public $src;

    public function mount()
    {
        $this->getData();
    }

    public function getData()
    {
        $query = Purchase::with(['supplier', 'purchaseItems'])
            ->when($this->src, function ($q) {
                $q->where('invoice', 'like', '%' . $this->src . '%')
                    ->orWhere('amount', 'like', '%' . $this->src . '%')
                    ->orWhereHas('supplier', function ($sq) {
                        $sq->where('name', 'like', '%' . $this->src . '%');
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

    public function delete($id)
    {
        $item = Purchase::findOrFail($id);
        $item->delete();

        $this->getData();
    }

    public function render()
    {
        return view('livewire.pages.purchase.purchase-item')->layout('layouts.app')->title('Purchases list');
    }
}
