<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    {{ $css ?? '' }}
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-container">
                <div class="header">
                    <p class="title">Modina Aluminium Factory</p>
                    <p class="subtitle">Company title</p>
                </div>

                <livewire:layout.navigation>
            </div>
        </div>

        <!-- Main Container -->
        <div class="main-container">
            <livewire:layout.header>

                <div class="main-content">
                    <!-- container header -->
                    
                    {{ $slot }}

                    <footer class="">
                        <span>Copyright &copy; 2024. All rights reserved.</span>
                        <span>Design with by MD Hasibur Rahman</span>
                    </footer>
                </div>

        </div>
    </div>

    <form method="POST" action="{{ route('logout') }}" class="logout">
        @csrf
    </form>

    @livewireScripts
    {{ $js ?? '' }}
</body>

</html>