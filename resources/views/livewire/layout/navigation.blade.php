@php
    $user = Auth::user();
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
