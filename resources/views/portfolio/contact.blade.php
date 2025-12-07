@extends('layouts.app')

@section('title', 'Contact')

@section('content')

<h1 class="text-3xl font-bold mb-6">My Contact</h1>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    <!-- Contoh Kontak 1: Email -->
    <div class="bg-white dark:bg-gray-900 shadow rounded-xl p-5 border dark:border-gray-700 flex items-center space-x-4">
        <div class="text-indigo-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H8m8 4H8m8-8H8m-4 4h16M4 6h16M4 18h16" />
            </svg>
        </div>
        <div>
            <h2 class="font-semibold text-lg">Email</h2>
            <p class="text-gray-600 dark:text-gray-300">myemail@arhanramadhan243.com</p>
        </div>
    </div>

    <!-- Contoh Kontak 2: Telepon -->
    <div class="bg-white dark:bg-gray-900 shadow rounded-xl p-5 border dark:border-gray-700 flex items-center space-x-4">
        <div class="text-green-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2V5zM3 15a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2v-2zM15 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM15 15a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
        </div>
        <div>
            <h2 class="font-semibold text-lg">Phone</h2>
            <p class="text-gray-600 dark:text-gray-300">+62 821-9926-3224</p>
        </div>
    </div>

    <!-- Contoh Kontak 3: Instagram -->
    <div class="bg-white dark:bg-gray-900 shadow rounded-xl p-5 border dark:border-gray-700 flex items-center space-x-4">
        <div class="text-pink-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 2 .2 2.5.4a4.9 4.9 0 011.7 1.1 4.9 4.9 0 011.1 1.7c.2.5.3 1.3.4 2.5.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c-.1 1.2-.2 2-.4 2.5a4.9 4.9 0 01-1.1 1.7 4.9 4.9 0 01-1.7 1.1c-.5.2-1.3.3-2.5.4-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-2-.2-2.5-.4a4.9 4.9 0 01-1.7-1.1 4.9 4.9 0 01-1.1-1.7c-.2-.5-.3-1.3-.4-2.5C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.9c.1-1.2.2-2 .4-2.5a4.9 4.9 0 011.1-1.7 4.9 4.9 0 011.7-1.1c.5-.2 1.3-.3 2.5-.4C8.4 2.2 8.8 2.2 12 2.2m0-2.2C8.7 0 8.3 0 7 .1 5.7.2 4.6.4 3.7.7a7.1 7.1 0 00-2.6 1.6A7.1 7.1 0 00.7 5c-.3.9-.5 2-.6 3.3C0 8.7 0 9.1 0 12s0 3.3.1 4.7c.1 1.3.3 2.4.6 3.3a7.1 7.1 0 001.6 2.6 7.1 7.1 0 002.6 1.6c.9.3 2 .5 3.3.6C8.7 24 9.1 24 12 24s3.3 0 4.7-.1c1.3-.1 2.4-.3 3.3-.6a7.1 7.1 0 002.6-1.6 7.1 7.1 0 001.6-2.6c.3-.9.5-2 .6-3.3.1-1.4.1-1.8.1-4.7s0-3.3-.1-4.7c-.1-1.3-.3-2.4-.6-3.3a7.1 7.1 0 00-1.6-2.6A7.1 7.1 0 0019.3.7c-.9-.3-2-.5-3.3-.6C15.3 0 14.9 0 12 0z" />
                <path d="M12 5.8a6.2 6.2 0 100 12.4 6.2 6.2 0 000-12.4zm0 10.2a4 4 0 110-8 4 4 0 010 8z" />
                <circle cx="18.4" cy="5.6" r="1.44" />
            </svg>
        </div>
        <div>
            <h2 class="font-semibold text-lg">Instagram</h2>
            <p class="text-gray-600 dark:text-gray-300">@arhanramadhan</p>
        </div>
    </div>

    <!-- Tambahkan kontak lain sesuai kebutuhan -->

</div>

@endsection