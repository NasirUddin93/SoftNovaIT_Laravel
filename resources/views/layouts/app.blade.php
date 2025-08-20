{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SoftNovaIT')</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <!-- Tailwind CSS CDN fallback -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/jquery.js') }}"></script>
    <!-- Alpine.js for interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-white">
    {{-- Navbar --}}
    @include('layouts.navbar')
    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>
    {{-- Footer --}}
    @include('layouts.footer')
</body>
</html>
