<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Http\Controllers\Controller;


class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects= auth()->user()->projects()->latest()->get();

        return view('projects.index',compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $req)
    {
        $validated=$req->validate([
            'title'=>['required','string','max:200'],
            'description'=>['nullable','string'],
        ]);
        auth()->user()->projects()->create($validated);
        return redirect()->route('projects.index')->with('success','project add success');
    }

    /**
     * Display the specified resource.
     */
    private function authOwner(Project $project):void{
        if ($project->user_id !== auth()->id()){
            abort(403);
        };
    }
    public function show(Request $request, Project $project)
    {
        // $this->authOwner($project);

        $query = $project->tasks()->with('comments.user')->latest();

        if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

        if ($request->filled('priority')) {
                $query->where('priority', $request->priority);
            }

        if ($request->filled('search')) {
                $query->where('title', 'like', '%' . $request->search . '%');
            }

        $tasks = $query->get();

        return view('projects.show', compact('project', 'tasks'));
}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $this->authOwner($project);
        return view('projects.edit',compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $req, Project $project)
    {
        $this->authOwner($project);
        $validated=$req->validate([
            'title'=>['required','string','max:200'],
            'description'=>['nullable','string']
        ]);
        $project->update($validated);
        return redirect()->route('projects.index')->with('success','update project success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $this->authOwner($project);
        $project->delete();
        return redirect()->route('projects.index')->with('success','delete project success');
    }
}
