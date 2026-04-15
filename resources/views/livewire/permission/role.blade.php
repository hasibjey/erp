<section>
    <livewire:layout.content-header title="Roles & Permisssion"
        :bredcrumbs="['dashboard' => 'dashboard', 'Role' => '']">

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

                        <div class="table-responsive">
                            <table class="table table-dashed-b">
                                <thead class="table-light">
                                    <tr>
                                        <th class="w-40">Name</th>
                                        <th class="w-40">Permissions</th>
                                        <th class="w-10">Active</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($roles as $role)
                                    <tr>
                                        <td>{{ $role->name }}</td>
                                        <td class="text-xs capitalize">
                                            {{ $role->permissions->pluck('name')->implode(', ') }}
                                        </td>
                                        <td>
                                            <div class="action">
                                                <button wire:click="edit({{ $role->id }})">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        class="size-3.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                    </svg>
                                                </button>
                                                <button wire:click="delete({{ $role->id }})"
                                                    onclick="confirm('Are you sure?') || event.stopImmediatePropagation()">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        class="size-4">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- @if ($roles->count() < $total ) <div x-data x-intersect="$wire.loadMore()"
                            class="h-10 flex justify-center items-center mt-6">
                            <span class="text-gray-400">Loading...</span>
                    </div>
                    @endif --}}
                </div>
            </div>


            <!-- Data form -->
            <div class="card col-span-1">
                <div class="card-header">
                    <h4>Permission {{ $isUpdated ? 'Update' : 'Insert' }}</h4>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="{{ $isUpdated ? 'update' : 'store' }}">
                        <div class="form-group">
                            <label for="" class="form-label">Name</label>
                            <input type="text" class="form-control" placeholder="Enter your name" wire:model="name">
                            @error('name')
                            <p class="form-text-error">{{ $message }}</p>
                            @enderror
                        </div>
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
                            <div class="form-checkbox capitalize mt-1">
                                <input type="checkbox" id="permission_{{ $per->id }}" wire:model="permission"
                                    value="{{ $per->name }}" class="permission" checked>
                                <label for="permission_{{ $per->id }}">
                                    {{ $per->name }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                        <div class="btn-group justify-center mt-10">
                            <button type="reset" class="btn btn-danger w-full">Clear</button>
                            <button type="submit" class="btn btn-success w-full">{{ $isUpdated ? 'Update' : 'Save ' }}</button>
                        </div>
                    </form>
                </div>
            </div>
            </div>
        </main>
</section>