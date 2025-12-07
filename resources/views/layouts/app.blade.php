<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-100">

    {{-- Sidebar --}}
    @include('layouts.sidebar')

    {{-- Konten (digeser agar tidak tertutup sidebar) --}}
    <div class="pl-72 pr-6">

        {{-- Header --}}
        @include('layouts.header')

        {{-- Isi halaman --}}
        <main class="mt-6">
            @yield('content')
        </main>

        {{-- Footer --}}
        @include('layouts.footer')

    </div>

</body>

</html>