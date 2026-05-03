<section>
    <livewire:layout.content-header title="Admins" :bredcrumbs="['dashboard' => 'dashboard', 'admins' => '']">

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
                                    <th class="w-[30%]">Name</th>
                                    <th class="w-[30%]">Email</th>
                                    <th class="w-[20%]">Role</th>
                                    <th class="w-[10%]">Status</th>
                                    <th class="w-[10%]">Active</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    <tr>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ $item->roles->first()->name }}</td>
                                        <td>
                                            @can('admin status')
                                                <x-form.switch-btn label="" class="success" id="{{ $item->id }}"
                                                    wire:change="status({{ $item->id }})" :checked="$item->active ? true : false" />
                                            @endcan
                                        </td>
                                        <td>
                                            <div class="action">
                                                @can('admin edit')
                                                    <x-btn.table-btn icon="edit"
                                                        wire:click="edit({{ $item->id }})" />
                                                @endcan
                                                @can('admin delete')
                                                    <x-btn.table-btn icon="refresh"
                                                        wire:click="resetPassword({{ $item->id }})" />
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </x-table.table>

                        @if ($items->count() < $total_item)
                            <div x-data x-intersect="$wire.loadMore()"
                                class="h-10 flex justify-center items-center mt-6">
                                <span class="text-gray-400">Loading...</span>
                            </div>
                        @endif
                    </div>
                </div>


                <!-- Data form -->
                @can('admin form')
                    <x-form.base title="Admin" action="{{ $isUpdated ? 'update' : 'store' }}">
                        <x-form.input label="Name" name="name" placeholder="Enter admin name" />

                        <x-form.input label="Email address" name="email" placeholder="Enter admin email address" />

                        <div class="form-group">
                            <label for="" class="form-label">Roles</label>
                            @error('roleSelected')
                                <div class="form-text-error">{{ $message }}</div>
                            @enderror
                            <div class="grid grid-cols-2 gap-x-5 gap-y-1">
                                @foreach ($roles as $role)
                                    <x-form.radio label="{{ $role->name }}" name="roleSelected"
                                        value="{{ $role->name }}" class="form-radio-tick" />
                                @endforeach
                            </div>
                        </div>
                    </x-form.base>
                @endcan
            </div>
        </main>
</section>
