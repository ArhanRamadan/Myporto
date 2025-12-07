<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $projects = Project::latest()->paginate(10);
        return view('admin.dashboard', compact('projects'));
    }

    // PROJECT CRUD
    public function projectIndex()
    {
        $projects = Project::latest()->paginate(10);
        return view('admin.projects.index', compact('projects'));
    }

    public function projectCreate()
    {
        return view('admin.projects.create');
    }

    public function projectStore(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'image' => 'nullable|image'
        ]);

        $project = new Project();
        $project->title = $request->title;
        $project->description = $request->description;

        if ($request->hasFile('image')) {
            $project->image = $request->image->store('public/projects');
        }

        $project->save();

        return redirect()->route('admin.project.index')->with('success', 'Project created!');
    }

    public function projectEdit($id)
    {
        $project = Project::findOrFail($id);
        return view('admin.projects.edit', compact('public/projects'));
    }

    public function projectUpdate(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'image' => 'nullable|image'
        ]);

        $project->title = $request->title;
        $project->description = $request->description;

        if ($request->hasFile('image')) {
            $project->image = $request->image->store('projects');
        }

        $project->save();

        return redirect()->route('admin.project.index')->with('success', 'Project updated!');
    }

    public function projectDelete($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return back()->with('success', 'Project deleted!');
    }
}
