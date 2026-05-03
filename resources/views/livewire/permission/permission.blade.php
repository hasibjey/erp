<section>
    <livewire:layout.content-header title="Permissions" :bredcrumbs="['dashboard' => 'dashboard', 'permission' => '']">

        <main>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-y-4 lg:gap-x-4">
                <!-- Data table -->
                <div class="card col-span-2">
                    <div class="card-header">
                    </div>
                    <div class="card-body">
                        <div class="table-tools">
                            <select name="" id="" class="form-select form-select-sm !w-14">
                                <option value="">10</option>
                                <option value="">20</option>
                                <option value="">30</option>
                                <option value="">100</option>
                            </select>

                            <input type="search" class="form-control form-control-sm !w-52" placeholder="Search..."
                                wire:model.live="src">
                        </div>

                        <x-table.table class="table-dashed-b">
                            <thead class="table-light">
                                <tr>
                                    <th class="w-[40%]">Name</th>
                                    <th class="w-[10%]">Active</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $permission)
                                    <tr>
                                        <td>{{ $permission->name }}</td>
                                        <td>
                                            <x-table.button :id="$permission->id" role="permission" :view="false" />
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </x-table.table>

                        <x-loading :count="$items->count()" :total="$total_item" />
                    </div>
                </div>


                <!-- Data form -->
                <x-form.base title="Permission" :action="$isUpdated ? 'update' : 'store'" :isButton=false>
                    <x-form.input label="Name" name="name" placeholder="Enter your name" />

                    <div class="btn-group justify-center mt-10">
                        <button type="submit" class="btn btn-success w-full"
                            wire:click.prevent='{{ $isUpdated ? 'update' : 'save' }}'>{{ $isUpdated ? 'Update' : 'Save ' }}</button>
                        @if (!$isUpdated)
                            <button type="submit" class="btn btn-success w-full"
                                wire:click.prevent='{{ $isUpdated ? 'updateGroup' : 'store' }}'>Group</button>
                        @endif
                        <button type="reset" class="btn btn-danger w-full"
                            wire:click.prevent='resetData'>Clear</button>
                    </div>
                </x-form.base>
        </main>
</section>
