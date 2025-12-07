<?php

namespace App\Http\Controllers;

use App\Models\Project;

class PortfolioController extends Controller
{
    public function home()
    {
        return view('portfolio.home');
    }

    public function projects()
    {
        $projects = Project::latest()->get(); // <-- ambil data project
        return view('portfolio.projects', compact('projects')); // <-- kirim ke view
    }

    public function contact()
    {
        return view('portfolio.contact');
    }

    public function about()
    {
        return view('portfolio.about');
    }

    public function projectDetail($slug)
    {
        $project = Project::where('slug', $slug)->firstOrFail();
        return view('portfolio.project-detail', compact('project'));
    }
}
