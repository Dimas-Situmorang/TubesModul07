<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'App')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body class="bg-gray-50 text-gray-900">

    <div class="min-h-screen">
        {{-- header + sidebar include --}}
        @include('components.inc_headerdb')

        <div class="container mx-auto p-4 lg:pl-72 mt-6">
            @yield('content')
        </div>
    </div>

    {{-- Global scripts --}}
    @stack('scripts')

    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const mainContent = document.querySelector('.container');
            const menuButton = document.getElementById('menuButton');

            if (sidebar) sidebar.classList.toggle('left-[-300px]');
            if (mainContent) mainContent.classList.toggle('lg:pl-72');
            if (menuButton) menuButton.classList.toggle('hidden');
        }
    </script>
</body>
</html>
