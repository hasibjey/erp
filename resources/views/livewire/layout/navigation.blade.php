@php
    $user = Auth::user();
    $purchase = Route::is('purcheses', 'purcheses.list');
    $sales = Route::is('sales', 'sales.list');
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
        @can('purchese view', $user)
            <li class="nav-item">
                <a href="{{ route('purcheses') }}" class="nav-link {{ $purchase ? 'dropdown-active' : '' }}" wire:navigate>
                    <div>
                        <span class="nav-icon">
                            <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 122.43 122.88"
                                style="enable-background:new 0 0 122.43 122.88" xml:space="preserve" fill="currentColor">
                                <style type="text/css">
                                    .st0 {
                                        fill-rule: evenodd;
                                        clip-rule: evenodd;
                                    }
                                </style>
                                <g>
                                    <path class="st0"
                                        d="M22.63,12.6h93.3c6.1,0,5.77,2.47,5.24,8.77l-3.47,44.23c-0.59,7.05-0.09,5.34-7.56,6.41l-68.62,8.73 l3.63,10.53c29.77,0,44.16,0,73.91,0c1,3.74,2.36,9.83,3.36,14h-12.28l-1.18-4.26c-24.8,0-34.25,0-59.06,0 c-13.55-0.23-12.19,3.44-15.44-8.27L11.18,8.11H0V0h19.61C20.52,3.41,21.78,9.15,22.63,12.6L22.63,12.6z M63.49,23.76h17.76v18.02 h15.98L72.39,65.95L47.51,41.78h15.98V23.76L63.49,23.76z M53.69,103.92c5.23,0,9.48,4.25,9.48,9.48c0,5.24-4.24,9.48-9.48,9.48 c-5.24,0-9.48-4.24-9.48-9.48C44.21,108.17,48.45,103.92,53.69,103.92L53.69,103.92z M92.79,103.92c5.23,0,9.48,4.25,9.48,9.48 c0,5.24-4.25,9.48-9.48,9.48c-5.24,0-9.48-4.24-9.48-9.48C83.31,108.17,87.55,103.92,92.79,103.92L92.79,103.92z" />
                                </g>
                            </svg>
                        </span>
                        <span>Purcheses</span>
                    </div>
                </a>
            </li>
        @endcan
        @can('purchese view', $user)
            <li class="nav-item">
                <a href="{{ route('sales') }}" class="nav-link {{ $sales ? 'dropdown-active' : '' }}" wire:navigate>
                    <div>
                        <span class="nav-icon">
                            <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 122.43 122.88"
                                style="enable-background:new 0 0 122.43 122.88" xml:space="preserve" fill="currentColor">
                                <style type="text/css">
                                    .st0 {
                                        fill-rule: evenodd;
                                        clip-rule: evenodd;
                                    }
                                </style>
                                <g>
                                    <path
                                        d="M3.92,22.79C1.81,22.79,0,20.98,0,18.77c0-2.11,1.81-3.92,3.92-3.92h5.43c0.1,0,0.3,0,0.41,0c3.62,0.1,6.84,0.8,9.54,2.51 c3.01,1.91,5.22,4.82,6.43,9.15c0,0.1,0,0.2,0.1,0.3l1,4.03h19.02v7.83h-16.8l0,0l8.94,33.67h63.4l8.34-33.67h-9.85v-7.83h13.92 h0.96c2.21,0,3.92,1.81,3.92,3.92c0,0.41-0.11,0.8-0.2,1.21l-10.25,41.3c-0.4,1.81-2.01,3.01-3.81,3.01l0,0H40.09 c1.41,5.22,2.81,8.04,4.72,9.35c2.31,1.51,6.34,1.6,13.07,1.51h0.1l0,0h45.42c2.21,0,3.92,1.81,3.92,3.92 c0,2.21-1.8,3.92-3.92,3.92H57.98l0,0c-8.34,0.1-13.46-0.1-17.59-2.81c-4.22-2.81-6.43-7.64-8.64-16.38l0,0L18.29,28.83 c0-0.1,0-0.1-0.1-0.2c-0.6-2.21-1.6-3.72-3.01-4.52c-1.41-0.91-3.31-1.3-5.52-1.3c-0.1,0-0.2,0-0.3,0L3.92,22.79L3.92,22.79 L3.92,22.79L3.92,22.79z M72.92,1.07l16.26,13.35c1.99,1.6,2.31,4.53,0.71,6.52c-1.6,1.99-4.53,2.31-6.52,0.71l-8.77-7.3l0.01,26.2 c0,2.56-2.07,4.63-4.63,4.63c-2.55,0-4.63-2.07-4.63-4.63l-0.01-26.21l-8.78,7.3c-1.99,1.6-4.91,1.28-6.52-0.71 c-1.6-1.99-1.28-4.91,0.71-6.52L67.02,1.07l0.05-0.04c1.71-1.33,3.94-1.43,5.79,0L72.92,1.07L72.92,1.07L72.92,1.07z M81.49,58.08 c0-1.24,1.23-2.24,2.73-2.24c1.51,0,2.73,1,2.73,2.24v4.71c0,1.24-1.23,2.24-2.73,2.24c-1.51,0-2.73-1-2.73-2.24V58.08L81.49,58.08 L81.49,58.08z M65.12,58.08c0-1.24,1.23-2.24,2.73-2.24c1.51,0,2.73,1,2.73,2.24v4.71c0,1.24-1.23,2.24-2.73,2.24 c-1.51,0-2.73-1-2.73-2.24V58.08L65.12,58.08L65.12,58.08z M48.76,58.08c0-1.24,1.23-2.24,2.73-2.24c1.51,0,2.73,1,2.73,2.24v4.71 c0,1.24-1.23,2.24-2.73,2.24c-1.51,0-2.73-1-2.73-2.24V58.08L48.76,58.08L48.76,58.08z M91.64,103.58c5.33,0,9.65,4.32,9.65,9.65 s-4.32,9.65-9.65,9.65c-5.32,0-9.65-4.32-9.65-9.65S86.32,103.58,91.64,103.58L91.64,103.58L91.64,103.58L91.64,103.58z M49.34,103.58c5.32,0,9.65,4.32,9.65,9.65s-4.32,9.65-9.65,9.65s-9.65-4.32-9.65-9.65S44.01,103.58,49.34,103.58L49.34,103.58 L49.34,103.58L49.34,103.58z" />
                                </g>
                            </svg>
                        </span>
                        <span>Sells</span>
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
