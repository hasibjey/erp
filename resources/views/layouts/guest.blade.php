<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>

<body>
    <div class="wrapper">
        <div class="auth-section">
            {{ $slot }}
        </div>
    </div>
</body>

</html>