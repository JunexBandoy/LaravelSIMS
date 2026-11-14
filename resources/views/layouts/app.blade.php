<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'SIMS'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation')

        {{-- <!-- Page Heading -->
        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                    1213
                </div>
            </header>
        @endisset --}}

        <!-- Page Content -->
        {{-- Page Content --}}
        <div class="flex min-h-screen">

            {{-- Sidebar --}}
            {{-- @include('partials.sidebar') --}}

            {{-- Right Side --}}
            <main class="flex min-h-screen w-full">

                {{-- Left Navbar --}}

                @include('profile.partials.navbar')


                {{-- Right Main Content --}}
                <div class="flex-1 min-w-0 w-full">
                    @yield('content')
                </div>

            </main>

        </div>
    </div>
</body>

</html>
