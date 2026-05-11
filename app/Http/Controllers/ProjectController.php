<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        // Eager load tasks to prevent infinite loops during count [cite: 5, 11]
        $projects = Project::with('tasks')->get();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        // Project name is required [cite: 10, 26]
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable'
        ]);

        Project::create($request->all());
        return redirect()->route('projects.index')->with('success', 'Project created successfully!');
    }

    public function show(Project $project)
    {
        // This will load the show page with the Livewire TaskManager [cite: 17, 18]
        return view('projects.show', compact('project'));
    }

    public function destroy(Project $project)
    {
        // Business Logic: Prevent deletion if there are incomplete tasks 
        if ($project->tasks()->where('is_completed', false)->exists()) {
            return back()->with('error', 'Cannot delete project: There are uncompleted tasks');
        }

        // If all tasks are completed, delete project and its tasks [cite: 15]
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Project deleted successfully!');
    }

    public function edit(Project $project)
{
    return view('projects.edit', compact('project'));
}

public function update(Request $request, Project $project)
{
    $request->validate(['name' => 'required']);
    $project->update($request->all());
    return redirect()->route('projects.index')->with('success', 'Project updated successfully!');
}
}