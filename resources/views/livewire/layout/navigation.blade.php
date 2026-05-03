@php
    $user = Auth::user();
    $customers = Route::is('customers', 'suppliers', 'employees', 'bank.account', 'bank', 'phonebook', 'designations');
    $customerCan = ['customer view', 'supplier view', 'employee view'];
    $settings = Route::is('admins', 'permission', 'role');
    $settingCan = ['admin view', 'permission view', 'role view'];
@endphp
<nav>
    <ul class="nav">
        <li class="nav-item">
            <a href="{{ route('dashboard') }}"
                class="nav-link {{ Route::current()->getName() == 'dashboard' ? 'active' : '' }}" wire:navigate>
                <div>
                    <span class="nav-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 7.125C2.25 6.504 2.754 6 3.375 6h6c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125h-6a1.125 1.125 0 0 1-1.125-1.125v-3.75ZM14.25 8.625c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v8.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 0 1-1.125-1.125v-8.25ZM3.75 16.125c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v2.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 0 1-1.125-1.125v-2.25Z" />
                        </svg>
                    </span>
                    <span>Dashboard</span>
                </div>
            </a>
        </li>
        @can('item view', $user)
            <li class="nav-item">
                <a href="{{ route('items') }}" class="nav-link {{ Route::current()->getName() == 'items' ? 'active' : '' }}"
                    wire:navigate>
                    <div>
                        <span class="nav-icon">
                            <svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 122.88 114.58" fill="currentColor">
                                <title>product</title>
                                <path
                                    d="M118.13,9.54a3.25,3.25,0,0,1,2.2.41,3.28,3.28,0,0,1,2,3l.57,78.83a3.29,3.29,0,0,1-1.59,3L89.12,113.93a3.29,3.29,0,0,1-2,.65,3.07,3.07,0,0,1-.53,0L3.11,105.25A3.28,3.28,0,0,1,0,102V21.78H0A3.28,3.28,0,0,1,2,18.7L43.89.27h0A3.19,3.19,0,0,1,45.63,0l72.5,9.51Zm-37.26,1.7-24.67,14,30.38,3.88,22.5-14.18-28.21-3.7Zm-29,20L50.75,64.62,38.23,56.09,25.72,63.17l2.53-34.91L6.55,25.49V99.05l77.33,8.6V35.36l-32-4.09Zm-19.7-9.09L56.12,8,45.7,6.62,15.24,20l16.95,2.17ZM90.44,34.41v71.12l25.9-15.44-.52-71.68-25.38,16Z" />
                            </svg>
                        </span>
                        <span>Items</span>
                    </div>
                </a>
            </li>
        @endcan
        @canany($customerCan, $user)
            <li class="nav-item">
                <a href="#" class="nav-link {{ $customers ? 'dropdown-active' : '' }}">
                    <div>
                        <span class="nav-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                            </svg>
                        </span>
                        <span>Stakeholders</span>
                    </div>
                    <span class="nav-icon-indicator -rotate-90 {{ $customers ? 'rotate-0' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </span>
                </a>
                <ul class="sub-nav {{ $customers ? 'active' : '' }}">
                    @can('customer view', $user)
                        <li class="sub-nav-item">
                            <a href="{{ route('customers') }}"
                                class="sub-nav-link {{ Route::current()->getName() == 'customers' ? 'active' : '' }}"
                                wire:navigate>Customers</a>
                        </li>
                    @endcan
                    @can('supplier view', $user)
                        <li class="sub-nav-item">
                            <a href="{{ route('suppliers') }}"
                                class="sub-nav-link {{ Route::current()->getName() == 'suppliers' ? 'active' : '' }}"
                                wire:navigate>Suppliers</a>
                        </li>
                    @endcan
                    @can('employee view', $user)
                        <li class="sub-nav-item">
                            <a href="{{ route('employees') }}"
                                class="sub-nav-link {{ Route::current()->getName() == 'employees' ? 'active' : '' }}"
                                wire:navigate>Employees</a>
                        </li>
                    @endcan
                    @can('bank view', $user)
                        <li class="sub-nav-item">
                            <a href="{{ route('bank.account') }}"
                                class="sub-nav-link {{ Route::current()->getName() == 'bank.account' ? 'active' : '' }}"
                                wire:navigate>Bank account</a>
                        </li>
                    @endcan
                    @can('bankname view', $user)
                        <li class="sub-nav-item">
                            <a href="{{ route('bank') }}"
                                class="sub-nav-link {{ Route::current()->getName() == 'bank' ? 'active' : '' }}"
                                wire:navigate>Bank</a>
                        </li>
                    @endcan
                    @can('phone view', $user)
                        <li class="sub-nav-item">
                            <a href="{{ route('phonebook') }}"
                                class="sub-nav-link {{ Route::current()->getName() == 'phonebook' ? 'active' : '' }}"
                                wire:navigate>Phonebooks</a>
                        </li>
                    @endcan
                    @can('designation view', $user)
                        <li class="sub-nav-item">
                            <a href="{{ route('designations') }}"
                                class="sub-nav-link {{ Route::current()->getName() == 'designations' ? 'active' : '' }}"
                                wire:navigate>Designations</a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcanany
        @canany($settingCan, $user)
            <li class="nav-item">
                <a href="#" class="nav-link {{ $settings ? 'dropdown-active' : '' }}">
                    <div>
                        <span class="nav-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4.5 12a7.5 7.5 0 0 0 15 0m-15 0a7.5 7.5 0 1 1 15 0m-15 0H3m16.5 0H21m-1.5 0H12m-8.457 3.077 1.41-.513m14.095-5.13 1.41-.513M5.106 17.785l1.15-.964m11.49-9.642 1.149-.964M7.501 19.795l.75-1.3m7.5-12.99.75-1.3m-6.063 16.658.26-1.477m2.605-14.772.26-1.477m0 17.726-.26-1.477M10.698 4.614l-.26-1.477M16.5 19.794l-.75-1.299M7.5 4.205 12 12m6.894 5.785-1.149-.964M6.256 7.178l-1.15-.964m15.352 8.864-1.41-.513M4.954 9.435l-1.41-.514M12.002 12l-3.75 6.495" />
                            </svg>
                        </span>
                        <span>Settings</span>
                    </div>
                    <span class="nav-icon-indicator -rotate-90 {{ $settings ? 'rotate-0' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </span>
                </a>
                <ul class="sub-nav {{ $settings ? 'active' : '' }}">
                    @can('admin view', $user)
                        <li class="sub-nav-item">
                            <a href="{{ route('admins') }}"
                                class="sub-nav-link {{ Route::current()->getName() == 'admins' ? 'active' : '' }}"
                                wire:navigate>Admins</a>
                        </li>
                    @endcan
                    @can('permission view', $user)
                        <li class="sub-nav-item">
                            <a href="{{ route('permission') }}"
                                class="sub-nav-link {{ Route::current()->getName() == 'permission' ? 'active' : '' }}"
                                wire:navigate>Permission</a>
                        </li>
                    @endcan
                    @can('role view', $user)
                        <li class="sub-nav-item">
                            <a href="{{ route('role') }}"
                                class="sub-nav-link {{ Route::current()->getName() == 'role' ? 'active' : '' }}"
                                wire:navigate>Role</a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcanany
    </ul>
</nav>
