<section>
    <livewire:layout.content-header title="Items" :bredcrumbs="['dashboard' => 'dashboard', 'Items' => '']">

        <main>
            <div class="@can('item form') grid grid-cols-1 lg:grid-cols-3  @endcan gap-y-4 lg:gap-x-4">
                <!-- Data table -->
                <div class="card col-span-2">
                    <div class="card-header">
                    </div>
                    <div class="card-body">
                        <x-table.tools :search="true" />

                        <x-table.table class="table-dashed-b">
                            <thead class="table-light">
                                <tr>
                                    <th class="w-[30%]">Name</th>
                                    <th class="w-[30%]">Type</th>
                                    <th class="w-[30%]">unit</th>
                                    <th class="w-[10%]">Active</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    <tr>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->type }}</td>
                                        <td>{{ $item->unit }}</td>
                                        <td>
                                            <x-table.button :id="$item->id" role="item" :show="false"/>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </x-table.table>

                        <x-loading :count="$items->count()" :total="$total_item" />
                    </div>
                </div>


                <!-- Data form -->
                @can('item form')
                    <x-form.base title="Item" action="{{ $isUpdated ? 'update' : 'store' }}" :isUpdated="$isUpdated">

                        <x-form.input label="Name" name="name" placeholder="Enter item name" />

                        <x-form.select name="type">
                            <option value="">Select type</option>
                            <option value="row">Row</option>
                            <option value="finish">Finish</option>
                            <option value="both">Both</option>
                        </x-form.select>

                        <x-form.select name="unit">
                            <option value="">Select unit</option>
                            <option value="kg">Kg</option>
                            <option value="pcs">Pcs</option>
                            <option value="litre">Litre</option>
                        </x-form.select>
                    </x-form.base>
                @endcan
            </div>
        </main>
</section>
