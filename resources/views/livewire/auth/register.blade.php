<section>
    <livewire:layout.content-header title="Admin list"
        :bredcrumbs="['dashboard' => 'dashboard', 'admins' => '']">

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
                        
                            <input type="search" class="form-control form-control-sm !w-52" placeholder="Search..." wire:model.live="src">
                        </div>

                        <div class="table-responsive">
                            <table class="table table-dashed-b">
                                <thead class="table-light">
                                    <tr>
                                        <th class="w-30">Name</th>
                                        <th class="w-30">Email</th>
                                        <th class="w-20">Role</th>
                                        <th class="w-10">Status</th>
                                        <th class="w-10">Active</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($admins as $admin)
                                        <tr>
                                            <td>{{ $admin->name }}</td>
                                            <td>{{ $admin->email }}</td>
                                            <td>{{ $admin->roles->first()->name }}</td>
                                            <td>
                                                @can('admin status')
                                                    <div class="switch success justify-center">
                                                        <input type="checkbox" id="switch-success_{{ $admin->id }}" class="peer" {{ $admin->active ? 'checked' : '' }}
                                                        wire:change="status({{ $admin->id }})">
                                                        <label for="switch-success_{{ $admin->id }}" class=""></label>
                                                    </div>
                                                @endcan
                                            </td>
                                            <td>
                                                <div class="action">
                                                    @can('admin edit')
                                                        <button wire:click="edit({{ $admin->id }})">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                                stroke-width="1.5" stroke="currentColor" class="size-3.5">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                            </svg>
                                                        </button>
                                                    @endcan
                                                    @can('admin delete')    
                                                        <button wire:click="resetPassword({{ $admin->id }})">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-repeat"
                                                                viewBox="0 0 16 16">
                                                                <path
                                                                    d="M11.534 7h3.932a.25.25 0 0 1 .192.41l-1.966 2.36a.25.25 0 0 1-.384 0l-1.966-2.36a.25.25 0 0 1 .192-.41m-11 2h3.932a.25.25 0 0 0 .192-.41L2.692 6.23a.25.25 0 0 0-.384 0L.342 8.59A.25.25 0 0 0 .534 9" />
                                                                <path fill-rule="evenodd"
                                                                    d="M8 3c-1.552 0-2.94.707-3.857 1.818a.5.5 0 1 1-.771-.636A6.002 6.002 0 0 1 13.917 7H12.9A5 5 0 0 0 8 3M3.1 9a5.002 5.002 0 0 0 8.757 2.182.5.5 0 1 1 .771.636A6.002 6.002 0 0 1 2.083 9z" />
                                                            </svg>
                                                        </button>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        @if ($admins->count() < $total )
                            <div x-data x-intersect="$wire.loadMore()" class="h-10 flex justify-center items-center mt-6">
                                <span class="text-gray-400">Loading...</span>
                            </div>
                        @endif
                    </div>
                </div>
            
            
                <!-- Data form -->
                <div class="card col-span-1">
                    <div class="card-header">
                        <h4>Admin {{ $isUpdate ? 'Update' : 'Insert' }}</h4>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="{{ $isUpdate ? 'update' : 'store' }}">
                            <div class="form-group">
                                <label for="" class="form-label">Name</label>
                                <input type="text" class="form-control" placeholder="Enter your name" wire:model="name">
                                @error('name')
                                <p class="form-text-error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="" class="form-label">Email address</label>
                                <input type="email" class="form-control" placeholder="Enter email address" wire:model="email">
                                @error('email')
                                <p class="form-text-error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="" class="form-label">Roles</label>
                                @error('roleSelected')
                                    <div class="form-text-error">{{ $message }}</div>
                                @enderror
                                <div class="grid grid-cols-2 gap-x-5 gap-y-1">
                                    @foreach ($roles as $role)
                                        <div class="form-radio form-radio-tick">
                                            <input type="radio" id="radio-{{ $role->id }}" value="{{ $role->name }}" wire:model="roleSelected">
                                            <label for="radio-{{ $role->id }}">{{ $role->name }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="btn-group justify-center mt-10">
                                <button type="reset" class="btn btn-danger w-full">Clear</button>
                                <button type="submit" class="btn btn-success w-full">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
</section>