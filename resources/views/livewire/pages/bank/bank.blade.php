<section>
    <livewire:layout.content-header title="Bank" :bredcrumbs="['dashboard' => 'dashboard', 'Bank' => '']">

        <main>
            <div class="@can('bankname form') grid grid-cols-1 lg:grid-cols-3  @endcan gap-y-4 lg:gap-x-4">
                <!-- Data table -->
                <div class="card col-span-2">
                    <div class="card-header">
                    </div>
                    <div class="card-body">
                        <x-table.tools :search="true" />

                        <x-table.table class="table-dashed-b">
                            <thead class="table-light">
                                <tr>
                                    <th class="w-[40%]">Name</th>
                                    <th class="w-[40%]">Short name</th>
                                    <th class="w-[10%]">Active</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    <tr>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->short_name }}</td>
                                        <td>
                                            <x-table.button :id="$item->id" role="bankname"/>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </x-table.table>

                        <x-loading :count="$items->count()" :total="$total_item" />
                    </div>
                </div>


                <!-- Data form -->
                @can('bankname form')
                    <x-form.base title="Bank name" action="{{ $isUpdated ? 'update' : 'store' }}" :isUpdated="$isUpdated"
                        :isDisabled="$isDisabled" :isButton="$isButton">
                        <x-form.input label="Bank Name" name="name" placeholder="Enter bank name" :disabled="$isDisabled" />
                        <x-form.input label="Short name" name="shortName" placeholder="Enter bank short name"
                            :disabled="$isDisabled" />
                    </x-form.base>
                @endcan
            </div>
        </main>
</section>
