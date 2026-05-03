<section>
    <x-ui.breadcrumb title="Employees" :breadcrumbs="['dashboard' => 'dashboard', 'employees' => '']" />

    <main>
        <!-- Data table -->
        <div class="card col-span-2">
            <div class="card-header">
                @can('employee form')
                    <div class="header-tools !justify-end">
                        <div class="button-group">
                            <button class="btn btn-success flex items-center gap-1 modal-btn" data-modal="employee">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3"
                                    stroke="currentColor" class="size-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15">
                                    </path>
                                </svg>
                                <span>Add employee</span>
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
                            <th class="w-[20%]">Phone</th>
                            <th class="w-[40%]">Address</th>
                            <th class="w-[10%]">Status</th>
                            <th class="w-[10%]">Active</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->phones[0]->number }} ({{ $item->phones[0]->notes }})</td>
                                <td>{{ $item->address }}</td>
                                <td>
                                    @can('admin status')
                                        <x-form.switch-btn label="" class="success" id="{{ $item->id }}"
                                            wire:change="status({{ $item->id }})" :checked="$item->status ? true : false" />
                                    @endcan
                                </td>
                                <td>
                                    <x-table.button :id="$item->id" role="employee" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-table.table>

                <x-loading :count="$items->count()" :total="$total_item" />
            </div>
        </div>


        <!-- Data form -->
        <x-ui.modal modalId="employee" modalTitle="Employee">
            <x-slot name="body">
                <x-form.base action="{{ $isUpdated ? 'update' : 'store' }}" type="modal" :isButton="$isButton">
                    <x-form.input label="Name" name="name" placeholder="Enter employee name" :disabled="$isDisabled" />

                    <x-form.input label="Phone" name="phone" placeholder="Enter employee phone number"
                        :disabled="$isDisabled" />

                    <x-form.input label="Contact role" name="contact_role" placeholder="Enter employee contact role"
                        :disabled="$isDisabled" />

                    <x-form.textarea label="Addrees" name="address" placeholder="Enter employee address" rows="2"
                        :disabled="$isDisabled" />

                    <x-form.input label="NID" name="nid" placeholder="Enter employee NID" :disabled="$isDisabled" />

                    <x-form.select label="Designation" name="designation" :disabled="$isDisabled">
                        <option value="">Select designation</option>
                        @foreach ($designations as $designation)
                            <option value="{{ $designation->id }}">{{ $designation->name }}</option>
                        @endforeach
                    </x-form.select>

                    <x-form.input label="Joining Date" name="joining_date" type="date"
                        placeholder="Enter employee joining date" :disabled="$isDisabled" />

                    <x-form.input label="Leaving Date" name="leaving_date" type="date"
                        placeholder="Enter employee leaving date" :disabled="$isDisabled" />

                    <x-form.select label="Salary type" name="salary_type" :disabled="$isDisabled">
                        <option value="">Select salary type</option>
                        <option value="weekly">weekly</option>
                        <option value="monthly">Monthly</option>
                    </x-form.select>

                    <x-form.input label="Salary" name="salary" placeholder="Enter employee salary"
                        :disabled="$isDisabled" />

                    <x-form.input label="Reference persion" name="reference_person"
                        placeholder="Enter employee reference persion" :disabled="$isDisabled" />
                </x-form.base>
            </x-slot>
        </x-ui.modal>
    </main>
</section>
