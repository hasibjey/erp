<section>
    <x-ui.breadcrumb title="Bank Account" :breadcrumbs="['dashboard' => 'dashboard', 'Bank account' => '']" />

    <main>
        <!-- Data table -->
        <div class="card col-span-2">
            <div class="card-header">
                @can('bank form')
                    <div class="header-tools !justify-end">
                        <div class="button-group">
                            <button class="btn btn-success flex items-center gap-1 modal-btn" data-modal="bankAccount">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3"
                                    stroke="currentColor" class="size-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15">
                                    </path>
                                </svg>
                                <span>Add account</span>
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
                            <th class="w-[25%]">Name</th>
                            <th class="w-[25%]">Bank name</th>
                            <th class="w-[20%]">Bank Account</th>
                            <th class="w-[20%]">Bank Branch</th>
                            <th class="w-[10%]">Active</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ $item->stakeholder?->name }}</td>
                                <td>{{ $item->bank?->name }}</td>
                                <td>{{ $item->account_number }}</td>
                                <td>{{ $item->branch }}</td>
                                <td>
                                    <x-table.button :id="$item->id" role="bank">
                                        <x-slot name="top">
                                            <button wire:click="copy({{ $item->id }})">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-clipboard" viewBox="0 0 16 16">
                                                    <path
                                                        d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1z" />
                                                    <path
                                                        d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0z" />
                                                </svg>
                                            </button>
                                        </x-slot>
                                    </x-table.button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-table.table>

                <x-loading :count="$items->count()" :total="$total_item" />
            </div>
        </div>


        <!-- Data form -->
        <x-ui.modal modalId="bankAccount"
            modalTitle="Bank account {{ $isUpdated ? 'Update' : ($isDisabled ? 'View' : 'Insert') }}">
            <x-slot name="body">
                <x-form.base title="Bank Account" action="{{ $isUpdated ? 'update' : 'store' }}" type="modal"
                    :isUpdated="$isUpdated" :isDisabled="$isDisabled" :isButton="$isButton">
                    <div class="form-group">
                        <label>Stakeholder name</label>
                        <div class="grid grid-cols-3 items-center">
                            <x-form.input name="stakeholder" placeholder="Code" :error="false" :formGroup="false"
                                :disabled="$isDisabled" />
                            <div class="col-span-2">
                                <x-form.select name="stakeholder" :error="false" :formGroup="false"
                                    :disabled="$isDisabled">
                                    <option value="">Select stakeholder</option>
                                    @foreach ($stakeholders as $stakeholder)
                                        <option value="{{ $stakeholder->id }}">{{ $stakeholder->name }}</option>
                                    @endforeach
                                </x-form.select>
                            </div>
                        </div>
                        @error('stakeholder')
                            <div class="form-text-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Bank name</label>
                        <div class="grid grid-cols-3 items-center">
                            <x-form.input name="bank" placeholder="Code" :error="false" :formGroup="false"
                                :disabled="$isDisabled" />
                            <div class="col-span-2">
                                <x-form.select name="bank" :error="false" :formGroup="false" :disabled="$isDisabled">
                                    <option value="">Select bank</option>
                                    @foreach ($banks as $bank)
                                        <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                                    @endforeach
                                </x-form.select>
                            </div>
                        </div>
                        @error('bank')
                            <div class="form-text-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <x-form.input name="account" placeholder="Account number" :disabled="$isDisabled" />

                    <x-form.input name="branch" placeholder="Branch name" :disabled="$isDisabled" />

                    <x-form.input name="routing" placeholder="Routing number" :disabled="$isDisabled" />


                </x-form.base>
            </x-slot>
        </x-ui.modal>
    </main>
</section>
