<section>
    <x-ui.breadcrumb title="Customers" :breadcrumbs="['dashboard' => 'dashboard', 'customers' => '']" />

    <main>
        <!-- Data table -->
        <div class="card col-span-2">
            <div class="card-header">
                @can('customer form')
                    <div class="header-tools !justify-end">
                        <div class="button-group">
                            <button class="btn btn-success flex items-center gap-1 modal-btn" data-modal="customer">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3"
                                    stroke="currentColor" class="size-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15">
                                    </path>
                                </svg>
                                <span>Add customer</span>
                            </button>
                        </div>
                    </div>
                @endcan
            </div>
            <div class="card-body">

                <x-table.tools :search="true" />

                <x-table.table class="table-dashed-b">
                    <thead class="table-light">
                        <tr>
                            <th class="w-[20%]">Name</th>
                            <th class="w-[20%]">Company</th>
                            <th class="w-[20%]">Phone</th>
                            <th class="w-[20%]">Address</th>
                            <th class="w-[10%]">Status</th>
                            <th class="w-[10%]">Active</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->company?->name }}</td>
                                <td>{{ $item->phones[0]->number }} ({{ $item->phones[0]->notes }})</td>
                                <td>{{ $item->address }}</td>
                                <td>
                                    @can('admin status')
                                        <x-form.switch-btn label="" class="success" id="{{ $item->id }}"
                                            wire:change="status({{ $item->id }})" :checked="$item->status ? true : false" />
                                    @endcan
                                </td>
                                <td>
                                    <x-table.button :id="$item->id" role="customer"/>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-table.table>

                <x-loading :count="$items->count()" :total="$total_item" />
            </div>
        </div>


        <!-- Data form -->
        <x-ui.modal modalId="customer"
            modalTitle="Customer {{ $isUpdated ? 'Update' : ($isDisabled ? 'View' : 'Insert') }}">
            <x-slot name="body">
                <x-form.base action="{{ $isUpdated ? 'update' : 'store' }}" type="modal" :isButton="$isButton">
                    <x-form.input label="Company name" name="company" placeholder="Enter customer company name" />

                    <x-form.input label="Name" name="name" placeholder="Enter customer name" />

                    <x-form.input label="Phone" name="phone" placeholder="Enter customer phone number" />

                    <x-form.input label="Contact role" name="contact_role" placeholder="Enter customer contact role" />

                    <x-form.textarea label="Addrees" name="address" placeholder="Enter customer address"
                        rows="2" />
                </x-form.base>
            </x-slot>
        </x-ui.modal>
    </main>
</section>
