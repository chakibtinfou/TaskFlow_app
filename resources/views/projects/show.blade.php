<x-app-layout>
    <x-slot name="header">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h2>{{ $project->title }}</h2>
            <div style="display:flex; gap:12px;">
                <a href="{{ route('projects.edit', $project) }}">edit</a>
                <a href="{{ route('projects.index') }}">return to the projects</a>
            </div>
        </div>
    </x-slot>

    <div style="max-width:900px; margin:24px auto; padding:0 16px;">
        <div style="background:#fff; border:1px solid #e5e7eb; border-radius:8px; padding:16px; margin-bottom:20px;">
            <h3 style="font-weight:bold; margin-bottom:8px;">description</h3>
            <p style="color:#374151;">{{ $project->description ?: 'without description' }}</p>
        </div>

        <div style="background:#fff; border:1px solid #e5e7eb; border-radius:8px; padding:16px;">
            <h3 style="font-weight:bold; margin-bottom:8px;">tasks</h3>
            <p style="color:#6b7280;">Tasks will be added here in the next step.</p>
        </div>
    </div>
    <div style="background:#fff; border:1px solid #e5e7eb; border-radius:8px; padding:16px;">
    <h3 style="font-weight:bold; margin-bottom:12px;">tasks</h3>

    @if (session('success'))
        <div style="background:#dcfce7; color:#166534; padding:10px; border-radius:6px; margin-bottom:14px;">
            {{ session('success') }}
        </div>
    @endif

        {{-- task add --}}
    <form method="POST" action="{{ route('tasks.store', $project) }}" style="margin-bottom:20px; padding-bottom:16px; border-bottom:1px solid #e5e7eb;">
        @csrf
        <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:10px;">
            <input type="text" name="title" value="{{ old('title') }}" placeholder="task title" required style="flex:2; min-width:200px; padding:8px;">

            <select name="priority" style="padding:8px;">
                <option value="low" @selected(old('priority') === 'low')>Low</option>
                <option value="medium" @selected(old('priority', 'medium') === 'medium')>Medium</option>
                <option value="high" @selected(old('priority') === 'high')>High</option>
            </select>

            <input type="date" name="due_date" value="{{ old('due_date') }}" style="padding:8px;">
        </div>

        <textarea name="description" rows="2" placeholder="description(optionel)" style="width:100%; padding:8px; margin-bottom:10px;">{{ old('description') }}</textarea>

        @error('title')
            <p style="color:#dc2626; font-size:13px; margin-bottom:8px;">{{ $message }}</p>
        @enderror

        <button type="submit">add task</button>
    </form>


        <form method="GET" action="{{ route('projects.show', $project) }}" style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:14px;">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="search in task title.."
            style="flex:1; min-width:180px; padding:7px;"
        >

        <select name="status" style="padding:7px;">
            <option value="">all status</option>
            <option value="todo" @selected(request('status') === 'todo')>To Do</option>
            <option value="in_progress" @selected(request('status') === 'in_progress')>In Progress</option>
            <option value="done" @selected(request('status') === 'done')>Done</option>
        </select>

        <select name="priority" style="padding:7px;">
            <option value="">all priority</option>
            <option value="low" @selected(request('priority') === 'low')>Low</option>
            <option value="medium" @selected(request('priority') === 'medium')>Medium</option>
            <option value="high" @selected(request('priority') === 'high')>High</option>
        </select>

        <button type="submit" style="padding:7px 12px;">submit</button>
        <a href="{{ route('projects.show', $project) }}" style="padding:7px 10px;">reset</a>
    </form>

    {{-- task section --}}
    @forelse ($tasks as $task)
        <div style="border:1px solid #e5e7eb; border-radius:6px; padding:12px; margin-bottom:10px; display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
            <div>
                <strong>{{ $task->title }}</strong>
                <div style="font-size:13px; color:#4b5563; margin-top:4px;">
                    ptiority: {{ $task->priority }}
                    @if ($task->due_date)
                        claiminig: {{ $task->due_date }}
                    @endif
                </div>
            </div>

            <div style="display:flex; gap:8px; align-items:center;">
                <form method="POST" action="{{ route('tasks.updateStatus', $task) }}">
                    @csrf
                    @method('PATCH')
                    <select name="status" onchange="this.form.submit()" style="padding:6px;">
                        <option value="todo" @selected($task->status === 'todo')>To Do</option>
                        <option value="in_progress" @selected($task->status === 'in_progress')>In Progress</option>
                        <option value="done" @selected($task->status === 'done')>Done</option>
                    </select>
                </form>

                <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('delete the task?')">delete</button>
                </form>
            </div>
        </div>
        <div style="margin-top:10px; padding-top:10px; border-top:1px dashed #d1d5db; width:100%;">
        <div style="font-size:13px; font-weight:bold; margin-bottom:6px;">
         comments({{ $task->comments->count() }})
        </div>

    @foreach ($task->comments as $comment)
        <div style="display:flex; justify-content:space-between; align-items:start; gap:8px; background:#f9fafb; padding:6px 10px; border-radius:4px; margin-bottom:6px;">
            <div style="font-size:13px;">
                <strong>{{ $comment->user->name }}:</strong>
                <span>{{ $comment->body }}</span>
            </div>

                <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="font-size:12px;">delete</button>
                </form>
            </div>
            @endforeach

            <form method="POST" action="{{ route('comments.store', $task) }}" style="display:flex; gap:6px; margin-top:6px;">
            @csrf
            <input type="text" name="body" placeholder="write a comment" required style="flex:1; padding:6px;">
            <button type="submit" style="padding:6px 10px;">send</button>
            </form>
        </div>

    @empty
        <p style="color:#6b7280;">no tasks right now</p>
    @endforelse
</div>

</x-app-layout>

