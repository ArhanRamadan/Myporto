@extends('layouts.app')

@section('title', 'Projects')

@section('content')

<h1 class="text-3xl font-bold mb-6">My Projects</h1>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    @forelse ($projects as $project)
    <div class="bg-white dark:bg-gray-900 shadow rounded-xl p-5 border dark:border-gray-700">
        @if ($project->image)
        <img src="{{ asset('assets/uploads/' . $project->image) }}"
            class="w-full h-40 object-cover rounded-lg mb-4">
        @endif

        <h2 class="text-xl font-semibold">{{ $project->title }}</h2>

        <p class="text-gray-600 dark:text-gray-300 mt-2">
            {{ Str::limit($project->description, 100) }}
        </p>

        @if ($project->url)
        <a href="{{ $project->url }}"
            target="_blank"
            class="mt-4 inline-block px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
            Lihat Project
        </a>
        @endif
    </div>
    @empty
    <p class="text-gray-500">Belum ada project ditambahkan.</p>
    @endforelse

</div>

@endsection