<section>
    <x-ui.breadcrumb title="Purcheses" :breadcrumbs="['dashboard' => 'dashboard', 'purchese' => '']" />

    <main>
        <div class="flex flex-col gap-5 no-print">
            <!-- Content navigation -->
            <div class="card">
                <div class="card-body pt-4">
                    <ul class="flex items-center justify-between gap-3">
                        <li>
                            <a href="{{ route('purcheses') }}" wire:navigate class="btn btn-secondary link min-w-25"
                                wire:click="new">New</a>
                        </li>
                        <li>
                            <button class="btn btn-secondary min-w-25" wire:click="last">Last</button>
                        </li>
                        <li>
                            <button class="btn btn-secondary min-w-25" wire:click="prev">Prev</button>
                        </li>
                        <li>
                            <button class="btn btn-secondary min-w-25" wire:click="next">Next</button>
                        </li>
                        <li>
                            <button class="btn btn-secondary min-w-25" wire:click="canUpdate">Edit</button>
                        </li>
                        <li>
                            <button class="btn btn-secondary min-w-25" onclick="printPurchase('purchase_prient')">Print</button>
                        </li>
                        <li>
                            <a href="{{ route('purcheses.list') }}" wire:navigate
                                class="btn btn-secondary link min-w-25">List</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card">
                <div class="card-body pt-4">
                    <form wire:submit.prevent="store">

                        <div class="grid grid-cols-6 gap-5">
                            <x-form.input label="Invoice" name="invoice" wire:model.live="invoice" :autofocus="true" />

                            <x-form.input label="Date" name="date" type="date" wire:model="date"
                                :disabled="!$isVisible" />

                            <div class="col-span-4">
                                <label class="form-label pb-1">Supplier</label>
                                <div class="grid grid-cols-4 items-center">
                                    <x-form.input name="supplier" id="supplier_code" :formGroup="false" :error="false"
                                        :disabled="!$isVisible" />
                                    <span class="col-span-3">
                                        <x-form.select name="supplier" :formGroup="false" :error="false"
                                            :disabled="!$isVisible">
                                            <option value="">Select Supplier</option>

                                            @foreach ($suppliers as $supplierData)
                                                <option value="{{ $supplierData->id }}">
                                                    {{ $supplierData->name }}
                                                </option>
                                            @endforeach
                                        </x-form.select>
                                    </span>

                                </div>
                                @error('supplier')
                                    <div class="form-text-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-5">
                            <x-form.textarea label="Note" name="note" :rows="1" :disabled="!$isVisible" />
                            <div class="form-group">
                                <label for="file" class="form-label">Image</label>
                                <input type="file" class="form-file" id="file" wire:model="image"
                                    @disabled(!$isVisible)>
                                @if ($image)
                                    <img src="{{ is_object($image) ? $image->temporaryUrl() : $image }}"
                                        alt="{{ $invoice }}"
                                        class="w-10 h-10 rounded border border-gray-300 p-0.5 cursor-pointer modal-btn"
                                        data-modal="purchase_image" />
                                @endif
                            </div>
                        </div>

                        @if ($isVisible && $isUpdated)
                            <div class="text-center">
                                <button class="btn btn-warning" type="button" wire:click="update">Update info</button>
                            </div>
                        @endif

                        <table class="w-full mt-5 border-collapse border border-gray-500">
                            <thead>
                                <tr>
                                    <th class="border p-1 w-[5%]">Code</th>
                                    <th class="border p-1 w-[40%]">Item</th>
                                    <th class="border p-1 w-[15%]">Qty</th>
                                    <th class="border p-1 w-[15%]">Rate</th>
                                    <th class="border p-1 w-[15%]">Price</th>
                                    @if ($isVisible)
                                        <th class="border p-1 w-[10%]">Action</th>
                                    @endif
                                </tr>
                            </thead>

                            <tbody>

                                {{-- add row --}}
                                @if ($isVisible)
                                    <tr>

                                        <td class="border">
                                            <input type="text" id="item"
                                                class="w-full p-1 text-xs outline-none text-center" placeholder="Code"
                                                wire:model="item">
                                        </td>

                                        <td class="border">
                                            <select class="w-full p-1 text-xs outline-none" wire:model="item">

                                                <option value="">Select Item</option>

                                                @foreach ($items as $product)
                                                    <option value="{{ $product->id }}">
                                                        {{ $product->name }}
                                                    </option>
                                                @endforeach

                                            </select>
                                        </td>

                                        <td class="border">
                                            <input type="number" class="w-full p-1 text-xs outline-none text-center"
                                                placeholder="0" min="0" wire:model.live="quantity">
                                        </td>

                                        <td class="border">
                                            <input type="number" class="w-full p-1 text-xs outline-none text-center"
                                                placeholder="0" min="0" wire:model.live="rate">
                                        </td>

                                        <td class="border">
                                            <input type="number" class="w-full p-1 text-xs outline-none text-center"
                                                placeholder="0" min="0" wire:model="price" disabled>
                                        </td>

                                        <td class="border">
                                            <button class="btn btn-success w-full p-1 text-xs !rounded-none">
                                                Add
                                            </button>
                                        </td>

                                    </tr>
                                @endif

                                {{-- data rows --}}
                                @foreach ($purchase?->purchaseItems ?? [] as $purchaseItem)
                                    <tr wire:key="item-{{ $purchaseItem->id }}">

                                        <td class="border">

                                            <input type="text" id="item_{{ $purchaseItem->id }}"
                                                class="w-full p-1 text-xs text-center outline-none"
                                                wire:model="itemsData.{{ $purchaseItem->id }}.item_id"
                                                @disabled($editId != $purchaseItem->id)>

                                        </td>

                                        <td class="border">

                                            <select class="w-full p-1 text-xs outline-none"
                                                wire:model="itemsData.{{ $purchaseItem->id }}.item_id"
                                                @disabled($editId != $purchaseItem->id)>

                                                <option value="">Select Item</option>

                                                @foreach ($items as $product)
                                                    <option value="{{ $product->id }}">
                                                        {{ $product->name }}
                                                    </option>
                                                @endforeach

                                            </select>

                                        </td>

                                        <td class="border">

                                            <input type="number" class="w-full p-1 text-xs text-center outline-none"
                                                wire:model.live="itemsData.{{ $purchaseItem->id }}.quantity"
                                                wire:keydown.enter="updateItem" @disabled($editId != $purchaseItem->id)>

                                        </td>

                                        <td class="border">

                                            <input type="number" class="w-full p-1 text-xs text-center outline-none"
                                                wire:model.live="itemsData.{{ $purchaseItem->id }}.rate"
                                                wire:keydown.enter="updateItem" @disabled($editId != $purchaseItem->id)>

                                        </td>

                                        <td class="border">

                                            <input type="number" class="w-full p-1 text-xs text-center outline-none"
                                                wire:model.live="itemsData.{{ $purchaseItem->id }}.price" disabled>

                                        </td>

                                        @if ($isVisible)
                                            <td class="border text-center">
                                                @if ($editId == $purchaseItem->id)
                                                    <button
                                                        class="btn btn-warning p-1 text-xs !rounded-none w-full">
                                                        Update
                                                    </button>
                                                @else
                                                    <x-table.button :id="$purchaseItem->id" :show="false"
                                                        role="employee" />
                                                @endif
                                            </td>
                                        @endif

                                    </tr>
                                @endforeach

                                {{-- total --}}
                                <tr>

                                    <th colspan="4" class="border text-right p-2">
                                        Total
                                    </th>

                                    <th class="border p-2">
                                        {{ $purchase->amount ?? 0 }}
                                    </th>
                                    @if ($isVisible)
                                        <th class="border"></th>
                                    @endif

                                </tr>

                            </tbody>

                        </table>

                    </form>

                </div>
            </div>
        </div>

      
        {{-- <div class="flex flex-col gap-2">
            <div class="print_header flex items-center gap-2 border-b-2 border-gray-500 p-2">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-50 h-auto">
                <ul class="text-lg text-center flex-1">
                    <li class="text-lg font-bold">Zarfbit Core</li>
                    <li>Phone: 01700000000</li>
                    <li>Address: 123 Main Street, City, Country</li>
                </ul>
            </div>
            
            <ul class="p-2">
                <li class="flex items-center gap-2 *:py-1">
                    <p class="w-24">Name</p>
                    <p class="w-1 text-center">:</p>
                    <p class="flex-1">{{ $purchase?->supplier->name }}</p>
                </li>
                <li class="flex items-center gap-2 *:py-1">
                    <p class="w-24">Phone</p>
                    <p class="w-1 text-center">:</p>
                    <p class="flex-1">{{ $purchase?->supplier->phones->first()?->number ?? 'N/A' }}</p>
                </li>
                <li class="flex items-center gap-2 *:py-1">
                    <p class="w-24">Address</p>
                    <p class="w-1 text-center">:</p>
                    <p class="flex-1">{{ $purchase?->supplier->address }}</p>
                </li>
            </ul>
            <table class="table table-solid">
                <thead>
                    <tr class="*:!text-center">
                        <th class="border p-1 w-[5%]">#</th>
                        <th class="border p-1 w-[50%]">Item</th>
                        <th class="border p-1 w-[15%]">Qty</th>
                        <th class="border p-1 w-[15%]">Rate</th>
                        <th class="border p-1 w-[15%]">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchase?->purchaseItems ?? [] as $purchaseItem)
                        <tr>
                            <td class="border p-1 w-[5%] !text-center">{{ $loop->iteration }}</td>
                            <td class="border p-1 w-[50%]">{{ $purchaseItem->item->name ?? 'N/A' }}</td>
                            <td class="border p-1 w-[15%] !text-center">{{ $purchaseItem->quantity }}</td>
                            <td class="border p-1 w-[15%] !text-center">{{ $purchaseItem->rate }}</td>
                            <td class="border p-1 w-[15%] !text-end">
                                {{ number_format($purchaseItem->price, 2) }}
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="2" class="!text-end font-bold">
                            Total quantity
                        </td>
                        <td class="font-bold !text-center">
                            {{ $purchase?->purchaseItems->sum('quantity') ?? 0 }}
                        </td>
                        <td class="!text-end p-2 font-bold">
                            Total
                        </td>
                        <td class="!text-end font-bold">
                            {{ number_format($purchase->amount ?? 0, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div> --}}
        <div class="print:block mt-10" id="purchase_prient">
            <x-prient :purchase="$purchase" />
        </div>

        <!-- Data form -->
        <x-ui.modal modalId="purchase_image" modalTitle="Purchase image">
            <x-slot name="body">
                <img src="{{ $image }}" alt="{{ $invoice }}"
                    class="w-full h-auto rounded border border-gray-300 p-0.5" />
            </x-slot>
        </x-ui.modal>
    </main>
</section>
