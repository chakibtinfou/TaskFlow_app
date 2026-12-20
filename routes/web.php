<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Models\Project;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CommentController;
use App\Models\Task;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('welcome');
});

Route::get('/dashboard', function () {
    $userId=auth()->id();
    $projectsCount=Project::where('user_id',$userId)->count();
    $tasksQuery=Task::whereHas('project',function ($query) use ($userId){
        $query->where('user_id',$userId);
    });
    $totalTasks=(clone $tasksQuery)->count();
    $todoCount=(clone $tasksQuery)->where('status','todo')->count();
    $inProgressCount=(clone $tasksQuery)->where('status','in_progress')->count();
    $doneCount=(clone $tasksQuery)->where('status','done')->count();

    $overdueCount=(clone $tasksQuery)
    ->where('status','!=','done')
    ->whereNotNull('due_date')
    ->whereDate('due_date','<',now()->toDateString())
    ->count();

    $recentTasks=(clone $tasksQuery)->with('project')->latest()->take(5)->get();

    return view('dashboard',compact(

        'projectsCount','totalTasks','todoCount','inProgressCount','doneCount','overdueCount','recentTasks'

    ));})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware('auth')->group(function(){
    Route::resource('projects',ProjectController::class);
});

Route::middleware('auth')->group(function (){
    Route::resource('projects',ProjectController::class);

    Route::post('/projects/{project}/tasks',[TaskController::class , 'store'])->name('tasks.store');
    Route::patch('/tasks/{task}/status',[TaskController::class , 'updateStatus'])->name('tasks.updateStatus');
    Route::put('/tasks/{task}',[TaskController::class,'update'])->name('tasks.update');
    Route::delete('/tasks/{task}',[TaskController::class,'destroy'])->name('tasks.destroy');

    Route::post('/tasks/{task}/comments',[CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}',[CommentController::class, 'destroy'])->name('comments.destroy');
});


require __DIR__.'/auth.php';
