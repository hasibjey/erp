<?php

namespace App\Livewire\Pages;

use App\Helpers\Common;
use App\Models\Item;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Stakeholder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;

class PurchaseController extends Component
{
    use WithFileUploads;

    public $purchase = null;

    public $items = [];
    public $suppliers = [];

    public $invoice;
    public $date;
    public $supplier;
    public $amount = 0;
    public $note;
    public $image;

    // add item
    public $item;
    public $quantity;
    public $rate;
    public $price;

    // edit
    public $editId;
    public $itemsData = [];

    public $isVisible = true;
    public $isUpdated = false;

    public function mount($invoice = null)
    {
        $this->date = date('Y-m-d');

        $this->items = Item::select('id', 'name')->get();
        $this->suppliers = Stakeholder::select('id', 'name')->get();

        $this->invoice = $invoice ?? $this->invoiceNumber();

        if ($invoice) {
            $this->loadPurchase();
            $this->isVisible = false;
        }
    }

    public function invoiceNumber()
    {
        $last = Purchase::latest()->first();

        return $last ? $last->invoice + 1 : 1;
    }

    public function updated()
    {
        if (!empty($this->editId)) {
            if ($this->itemsData[$this->editId]['quantity'] && $this->itemsData[$this->editId]['rate']) {

                $this->itemsData[$this->editId]['price'] = $this->itemsData[$this->editId]['quantity'] * $this->itemsData[$this->editId]['rate'];
            }
        }

        if ($this->quantity && $this->rate) {

            $this->price = $this->quantity * $this->rate;
        }
    }

    public function updatedInvoice()
    {
        $this->loadPurchase();
        $this->isVisible = false;
    }

    public function new()
    {
        $this->invoice = $this->invoiceNumber();
        $this->loadPurchase();

        $this->resetForm();
    }

    public function resetForm()
    {
        $this->date = date('Y-m-d');
        $this->supplier = null;
        $this->amount = 0;
        $this->note = null;

        $this->item = null;
        $this->quantity = null;
        $this->rate = null;
        $this->price = null;

        $this->itemsData = [];

        $this->editId = null;
        $this->isVisible = true;

        $this->dispatch('focus-input', id: 'invoice');
    }

    public function loadPurchase()
    {
        $this->purchase = Purchase::with(['supplier.phones', 'purchaseItems.item'])
            ->where('invoice', $this->invoice)
            ->first();

        if ($this->purchase) {

            $this->date = $this->purchase->date;
            $this->supplier = $this->purchase->stakeholder_id;
            $this->amount = $this->purchase->amount;
            $this->note = $this->purchase->note;
            $this->image = $this->purchase->image;

            $this->itemsData = [];

            foreach ($this->purchase->purchaseItems as $purchaseItem) {

                $this->itemsData[$purchaseItem->id] = [
                    'item_id' => $purchaseItem->item_id,
                    'quantity' => $purchaseItem->quantity,
                    'rate' => $purchaseItem->rate,
                    'price' => $purchaseItem->price,
                ];
            }
        }
    }

    public function store()
    {
        $this->validate([
            'invoice'   => ['required', 'numeric'],
            'date'      => ['required', 'date'],
            'supplier'  => ['required', 'exists:stakeholders,id'],

            'item'      => ['required', 'exists:items,id', 'numeric'],
            'quantity'  => ['required', 'numeric'],
            'rate'      => ['required', 'numeric'],
            'price'     => ['required', 'numeric'],
        ]);

        DB::beginTransaction();

        try {

            $purchase = Purchase::firstOrCreate(
                [
                    'invoice' => $this->invoice
                ],
                [
                    'date'           => $this->date,
                    'stakeholder_id' => $this->supplier,
                    'amount'         => 0,
                    'note'           => $this->note,
                    'reference_id'   => Auth::id()
                ]
            );

            $purchase->purchaseItems()->create([
                'item_id'  => $this->item,
                'quantity' => $this->quantity,
                'rate'     => $this->rate,
                'price'    => $this->price,
            ]);

            $totalAmount = PurchaseItem::where('purchase_id', $purchase->id)
                ->sum('price');

            $purchase->update([
                'amount' => $totalAmount
            ]);

            if ($this->image) {

                $folder = 'purchases';
                $name = 'purchase_' . $this->invoice;
                $filename = Common::ImageUpload($this->image, $folder, $name);

                $purchase->update([
                    'image' => $filename
                ]);
            }

            DB::commit();

            $this->item = null;
            $this->quantity = null;
            $this->rate = null;
            $this->price = null;

            $this->loadPurchase();

            $this->dispatch('focus-input', id: 'item');

            flash()->success('Item added successfully');
        } catch (\Throwable $th) {

            DB::rollBack();

            flash()->error($th->getMessage());
        }
    }

    public function canUpdate()
    {
        if(!Purchase::where('invoice', $this->invoice)->exists()) return;

        $this->isVisible = true;
        $this->isUpdated = true;
    }

    public function edit(int $id)
    {
        $this->editId = $id;

        $this->dispatch('focus-input', id: 'item_' . $id);
    }

    public function update()
    {
        $this->validate([
            'invoice'   => ['required', 'numeric'],
            'date'      => ['required', 'date'],
            'supplier'  => ['required'],
        ]);

        $purchase = Purchase::findOrFail($this->purchase->id);

        $purchase->update([
            'invoice' => $this->invoice,
            'date' => $this->date,
            'stakeholder_id' => $this->supplier,
            'note' => $this->note,
        ]);

        if ($this->image) {

            Common::ImageDelete($purchase->image);

            $folder = 'purchases';
            $name = 'purchase_' . $this->invoice;
            $filename = Common::ImageUpload($this->image, $folder, $name);

            $purchase->update([
                'image' => $filename
            ]);
        }


        $this->isVisible = false;
        $this->isUpdated = false;
    }

    public function updateItem()
    {
        DB::beginTransaction();

        try {

            $item = PurchaseItem::findOrFail($this->editId);

            $data = $this->itemsData[$this->editId] ?? [];

            $item->update([
                'item_id'  => $data['item_id'],
                'quantity' => $data['quantity'],
                'rate'     => $data['rate'],
                'price'    => $data['price'],
            ]);

            $total = PurchaseItem::where('purchase_id', $item->purchase_id)
                ->sum('price');

            Purchase::where('id', $item->purchase_id)->update([
                'amount' => $total
            ]);

            DB::commit();

            $this->editId = null;

            $this->loadPurchase();


            flash()->success('Item updated successfully');
        } catch (\Throwable $th) {

            DB::rollBack();
            dd($th);

            flash()->error($th->getMessage());
        }
    }

    public function delete(int $id)
    {
        DB::beginTransaction();

        try {

            $item = PurchaseItem::findOrFail($id);
            $purchaseId = $item->purchase_id;

            $item->delete();

            $total = PurchaseItem::where('purchase_id', $purchaseId)
                ->sum('price');

            Purchase::where('id', $purchaseId)->update([
                'amount' => $total
            ]);

            DB::commit();

            $this->loadPurchase();

            flash()->success('Item deleted successfully');
        } catch (\Throwable $th) {

            DB::rollBack();

            flash()->error($th->getMessage());
        }
    }

    public function prev()
    {
        $prevInvoice = Purchase::whereRaw('invoice + 0 < ?', [$this->invoice])
            ->orderByRaw('invoice + 0 DESC')
            ->value('invoice');

        if ($prevInvoice) {
            $this->invoice = $prevInvoice;
            $this->loadPurchase();
        }
    }

    public function next()
    {
        $nextInvoice = Purchase::whereRaw('invoice + 0 > ?', [$this->invoice])
            ->orderByRaw('invoice + 0 ASC')
            ->value('invoice');

        if ($nextInvoice) {
            $this->invoice = $nextInvoice;
            $this->loadPurchase();
        }
    }

    public function last()
    {
        $this->invoice = $this->invoiceNumber() - 1;
        $this->loadPurchase();
        $this->isVisible = false;
    }
    
    public function render()
    {
        return view('livewire.pages.purchase.purchase')->layout('layouts.app')->title('Purchases');
    }
}
