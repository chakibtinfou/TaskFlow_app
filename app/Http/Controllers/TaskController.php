<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use League\CommonMark\Extension\CommonMark\Parser\Inline\BacktickParser;

class TaskController extends Controller
{
    private function authProj(Project $project):void{
        if($project->user_id !== auth()->id()){
            abort(403);
        }
    }
    private function authTask(Task $task):void{
        $this->authProj($task->project);
    }

    public function store(Request $req,Project $project){
        $this->authProj($project);
        $validated=$req->validate([
            'title'=>['required','string','max:200'],
            'description'=>['nullable','string'],
            'priority'=>['required','in:low,medium,high'],
            'due_date'=>['nullable','date']
        ]);
        $project->tasks()->create([
            ...$validated,
            'status'=>'todo'
        ]);
        return back()->with('success','task add success');
    }

    public function updateStatus(Request $req,Task $task){
        $this->authTask($task);
        $validated=$req->validate([
            "status"=>['required','in:todo,in_progress,done'],
        ]);
        $task->update([
            'status'=>$validated['status'],
        ]);

        return back()->with('success','task status update success');
    }

    public function update(Request $req,Task $task){
        $this->authTask($task);
        $validated=$req->validate([
            'title'=>['required','string','max:200'],
            'description'=>['nullable','string'],
            'priority'=>['required','in:low,medium,high'],
            'due_date'=>['nullable','date']
        ]);
        $task->update($validated);

        return back()->with('success','success');
    }
    public function delete(Task $task){
        $this->authTask($task);
        $task->delete();
        return back()->with('delete success','task delete success');
    }
}
