<section>
    <livewire:layout.content-header title="Phonebook" :bredcrumbs="['dashboard' => 'dashboard', 'Phone' => '']">

        <main>
            <div class="@can('phone form') grid grid-cols-1 lg:grid-cols-3  @endcan gap-y-4 lg:gap-x-4">
                <!-- Data table -->
                <div class="card col-span-2">
                    <div class="card-header">
                    </div>
                    <div class="card-body">
                        <x-table.tools :search="true" />

                        <x-table.table class="table-dashed-b">
                            <thead class="table-light">
                                <tr>
                                    <th class="w-[45%]">Name</th>
                                    <th class="w-[45%]">Number</th>
                                    <th class="w-[10%]">Number</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    <tr>
                                        <td>{{ $item->name }}</td>
                                        <td colspan="2">
                                            <x-table.table class="table-dashed-b">
                                                <tbody>
                                                    @foreach ($item->phones as $phone)
                                                        <tr>
                                                            <td class="w[80%]">
                                                                {{ $phone->number }}
                                                                <span class="text-xs">({{ $phone->notes }})</span>
                                                            </td>
                                                            <td class="w-[20%]">
                                                                <x-table.button :id="$phone->id" role="phone" :show="false" />
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </x-table.table>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </x-table.table>

                        <x-loading :count="$items->count()" :total="$total_item" />
                    </div>
                </div>


                <!-- Data form -->
                @can('phone form')
                    <x-form.base title="Phone Number" action="{{ $isUpdated ? 'update' : 'store' }}" :isUpdated="$isUpdated">
                        <div class="form-group">
                            <label for="">Stakeholder</label>
                            <div class="grid grid-cols-3 items-center">
                                <x-form.input name="stakeholder" placeholder="Code" :formGroup="false" :error="false" />
                                <div class="col-span-2">
                                    <x-form.select name="stakeholder" :formGroup="false" :error="false">
                                        <option value="">Select stakeholder name</option>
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
                        
                        <x-form.input label="Number" name="number" placeholder="Enter phone nymber" />

                        <x-form.input label="Contact role" name="contact_role" placeholder="Enter Contact role" />
                    </x-form.base>
                @endcan
            </div>
        </main>
</section>
