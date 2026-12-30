<!DOCTYPE html>
<html lang="en-gb">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="https://unpkg.com/normalize.css@8.0.1/normalize.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css">

    <!-- versioned CSS and JS via Vite -->
    @vite(['resources/css/app.scss'])
    @stack('styles')
</head>

<body>

    <!-- Navbar -->
    <x-navbar></x-navbar>

    <div id="flash-message" class="container notification"
         role="status" aria-live="polite"
         {{ session('success') ? "" : "hidden"  }}>
        {{ session('success') }}
    </div>

    <!-- Main Content Area -->
    <main class="container">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="text-sm">
        &copy; {{ date('Y') }} {{ config('app.name') }}
    </footer>

</body>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.7/Sortable.min.js"></script>
@vite(['resources/js/app.js'])
@stack('scripts')
</html>
