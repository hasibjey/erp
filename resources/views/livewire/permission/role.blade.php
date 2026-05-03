<section>
    <livewire:layout.content-header title="Roles & Permisssion" :bredcrumbs="['dashboard' => 'dashboard', 'Role' => '']">

        <main>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-y-4 lg:gap-x-4">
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
                                    <th class="w-[40%]">Permissions</th>
                                    <th class="w-[10%]">Active</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $role)
                                    <tr>
                                        <td>{{ $role->name }}</td>
                                        <td class="text-xs capitalize">
                                            <div class="h-20 overflow-auto">
                                                {{ $role->permissions->pluck('name')->implode(', ') }}
                                            </div>
                                        </td>
                                        <td>
                                            <x-table.button :id="$role->id" role="role" :view="false" />
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </x-table.table>

                        <x-loading :count="$items->count()" :total="$total_item" />
                    </div>
                </div>


                <!-- Data form -->
                <x-form.base title="Role" action="{{ $isUpdated ? 'update' : 'store' }}">
                    <x-form.input label="Name" name="name" placeholder="Enter your name" />

                    <label for="" class="form-label">Permissions</label>
                    @error('permission')
                        <p class="form-text-error">{{ $message }}</p>
                    @enderror
                    {{-- <div class="form-checkbox capitalize mt-2">
                            <input type="checkbox" wire:model="selectAll" id="permission_all">
                            <label for="permission_all">All</label>
                        </div> --}}

                    <div class="grid grid-cols-2">
                        @foreach ($permissions as $per)
                            <x-form.checkbox label="{{ $per->name }}" name="permission" value="{{ $per->name }}"
                                class="capitalize mt-2" />
                        @endforeach
                    </div>
                </x-form.base>

        </main>
</section>
