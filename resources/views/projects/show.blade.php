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

    {{-- task section --}}
    @forelse ($project->tasks as $task)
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
    @empty
        <p style="color:#6b7280;">no tasks right now</p>
    @endforelse
</div>

</x-app-layout>

