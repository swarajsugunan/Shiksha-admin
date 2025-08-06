<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    @stack('styles')
</head>
<body>
    <!-- Include Header -->
    @include('layouts.header')

    <div class="main-container">
        <!-- Include Sidebar -->
        @include('layouts.sidebar')

        <!-- Main Content Section -->
        <div class="content">
            @yield('content')
        </div>
    </div>

    <!-- Include Footer -->
    @include('layouts.footer')

    @stack('scripts')
</body>
</html>
