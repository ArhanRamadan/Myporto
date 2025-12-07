@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="relative w-full h-[300px] overflow-hidden rounded-xl">
    <img src="{{ asset('assets/profile.jpeg') }}"
        alt="Hero Image"
        class="w-full h-full object-cover">

    <!-- Optional overlay -->
    <div class="absolute inset-0 bg-black/30"></div>

    <!-- Teks di atas image -->
    <div class="absolute inset-0 flex flex-col justify-center items-center text-white px-6">
        <h1 class="text-5xl font-bold mb-4 text-center">👋 Hi, I'm Your Name</h1>
        <p class="text-lg text-center max-w-2xl">
            Selamat datang di portofolio saya. Saya adalah developer web modern.
        </p>
        <a href="{{ route('projects') }}"
            class="mt-4 px-6 py-3 bg-indigo-600 rounded-lg hover:bg-indigo-700">
            Lihat Project Saya →
        </a>
    </div>
</div>


@endsection