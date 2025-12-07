@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Dashboard - Projects</h1>
    <a href="{{ route('admin.project.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
        Add Project
    </a>
</div>

@if(session('success'))
<div class="bg-green-100 text-green-800 p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

<table class="w-full bg-white shadow rounded-lg overflow-hidden">
    <thead class="bg-gray-200 text-left">
        <tr>
            <th class="p-3">ID</th>
            <th class="p-3">Title</th>
            <th class="p-3">Description</th>
            <th class="p-3">Image</th>
            <th class="p-3">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($projects as $project)
        <tr class="border-b">
            <td class="p-3">{{ $project->id }}</td>
            <td class="p-3">{{ $project->title }}</td>
            <td class="p-3">{{ Str::limit($project->description, 50) }}</td>
            <td class="p-3">
            <td class="p-3">
                @if($project->image)
                <img src="{{ asset('storage/' . str_replace('public/', '', $project->image)) }}" class="w-16 h-16 object-cover rounded">
                @endif
            </td>

            </td>
            <td class="p-3 space-x-2">
                <a href="{{ route('admin.project.edit', $project->id) }}" class="text-indigo-600 hover:underline">Edit</a>
                <form action="{{ route('admin.project.delete', $project->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline"
                        onclick="return confirm('Are you sure you want to delete this project?');">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="p-3 text-gray-500 text-center">No projects found.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-4">
    {{ $projects->links() }}
</div>
@endsection