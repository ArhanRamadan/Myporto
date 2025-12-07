@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
<h1 class="text-2xl font-bold mb-6">Edit Project</h1>

@if ($errors->any())
<div class="bg-red-100 text-red-800 p-3 rounded mb-4">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.project.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @method('PUT')
    <div>
        <label class="block mb-1 font-medium">Title</label>
        <input type="text" name="title" class="w-full p-3 rounded-lg border border-gray-300" value="{{ old('title', $project->title) }}">
    </div>
    <div>
        <label class="block mb-1 font-medium">Description</label>
        <textarea name="description" class="w-full p-3 rounded-lg border border-gray-300 h-32">{{ old('description', $project->description) }}</textarea>
    </div>
    <div>
        <label class="block mb-1 font-medium">Current Image</label>
        @if($project->image)
        <img src="{{ asset('storage/'.$project->image) }}" class="w-32 h-32 object-cover rounded mb-2">
        @endif
        <label class="block mb-1 font-medium">Change Image</label>
        <input type="file" name="image" class="w-full p-3 border rounded-lg">
    </div>
    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update</button>
</form>
@endsection
