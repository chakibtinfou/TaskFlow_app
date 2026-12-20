<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Task;
use Illuminate\Auth\Events\Validated;

class CommentController extends Controller
{
    public function store(Request $req, Task $task){
        // if($task->project->user_id !== auth()->id()){
            // abort(403);
        // }
        $validated=$req->validate([
            'body'=>['required','string','max:200'],
        ]);
        $task->comments()->create([
            'user_id'=>auth()->id(),
            'body'=> $validated['body'],
        ]);
        return back()->with('success','comment add success');
    }
    public function destroy(Comment $comment){
        $isCommentOwner=$comment->user_id === auth()->id();
        $isProjectOwner=$comment->task->project->user_id === auth()->id();
        if(! $isCommentOwner && ! $isProjectOwner){
            abort(403);
        }
        $comment->delete();
        return back()->with('success','comment is delete');
    }
}
