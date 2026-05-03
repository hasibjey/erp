<section>
    <livewire:layout.content-header title="Designation" :bredcrumbs="['dashboard' => 'dashboard', 'Designation' => '']">

        <main>
            <div class="@can('designation form') grid grid-cols-1 lg:grid-cols-3  @endcan gap-y-4 lg:gap-x-4">
                <!-- Data table -->
                <div class="card col-span-2">
                    <div class="card-header">
                    </div>
                    <div class="card-body">
                        <x-table.tools :search="true" />

                        <x-table.table class="table-dashed-b">
                            <thead class="table-light">
                                <tr>
                                    <th class="w-[90%]">Name</th>
                                    <th class="w-[10%]">Active</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    <tr>
                                        <td>{{ $item->name }}</td>
                                        <td>
                                            <x-table.button :id="$item->id" role="designation" :show="false"/>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </x-table.table>

                        <x-loading :count="$items->count()" :total="$total_item" />
                    </div>
                </div>


                <!-- Data form -->
                @can('designation form')
                    <x-form.base title="Designation" action="{{ $isUpdated ? 'update' : 'store' }}" :isUpdated="$isUpdated">
                        <x-form.input label="Designation" name="designation" placeholder="Enter designation" />
                    </x-form.base>
                @endcan
            </div>
        </main>
</section>
