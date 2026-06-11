<section>
    <x-ui.breadcrumb title="Purchase list" :breadcrumbs="['dashboard' => 'dashboard', 'purchase' => 'purcheses', 'list' => '']" />

    <main>
        <!-- Data table -->
        <div class="card col-span-2">
            <div class="card-header">
                @can('employee form')
                    <div class="header-tools !justify-end">
                        <div class="button-group">
                            <a href="{{ route('purcheses') }}" wire:navigate
                                class="btn btn-success flex items-center gap-1 modal-btn" data-modal="employee">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3"
                                    stroke="currentColor" class="size-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15">
                                    </path>
                                </svg>
                                <span>Add purchase</span>
                            </a>
                        </div>
                    </div>
                @endcan
            </div>
            <div class="card-body">
                <x-table.tools :search="true" />

                <x-table.table class="table-dashed-b">
                    <thead class="table-light">
                        <tr>
                            <th class="w-[15%]">Date</th>
                            <th class="w-[20%]">Invoice</th>
                            <th class="w-[40%]">Name</th>
                            <th class="w-[15%]">Amount</th>
                            <th class="w-[10%]">Active</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($item->date)->format('d-m-Y') }}</td>
                                <td>{{ $item->invoice }}</td>
                                <td>{{ $item->supplier?->name }}</td>
                                <td>{{ $item->amount }}</td>
                                <td>
                                    <x-table.button :id="$item->id" :show="false" :edit="false" role="employee">
                                        <x-slot name="top">
                                            <a href="{{ route('purcheses', [$item->id]) }}" wire:navigate>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
                                                    <path
                                                        d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z" />
                                                    <path
                                                        d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0" />
                                                </svg>
                                            </a>
                                        </x-slot>
                                    </x-table.button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-table.table>

                <x-loading :count="$items->count()" :total="$total_item" />
            </div>
        </div>
    </main>
</section>
