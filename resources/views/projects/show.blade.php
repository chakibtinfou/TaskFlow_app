<x-app-layout>
    <x-slot name="header">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
            <h2 style="font-weight:700; font-size:20px; margin:0;">{{ $project->title }}</h2>
            <div style="display:flex; gap:12px;">
                @if ($project->user_id === auth()->id())
                    <a href="{{ route('projects.edit', $project) }}" style="color:#2563eb; text-decoration:none;">edit</a>
                @endif
                <a href="{{ route('projects.index') }}" style="color:#374151; text-decoration:none;">return to the projects</a>
            </div>
        </div>
    </x-slot>

    <div style="max-width:920px; margin:24px auto; padding:0 16px; display:flex; flex-direction:column; gap:18px;">
        @if (session('success'))
            <div style="background:#dcfce7; color:#166534; padding:12px 14px; border-radius:8px;">
                {{ session('success') }}
            </div>
        @endif

        {{-- description --}}
        <div style="background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:16px;">
            <h3 style="font-weight:700; margin:0 0 8px;">description</h3>
            <p style="color:#374151; margin:0;">{{ $project->description ?: 'without description' }}</p>
        </div>

        {{-- task add --}}
        @if ($project->user_id === auth()->id())
        <div style="background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:16px;">
            <h3 style="font-weight:700; margin:0 0 12px;">add task</h3>

            <form method="POST" action="{{ route('tasks.store', $project) }}" style="display:flex; flex-direction:column; gap:10px;">
                @csrf
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <input
                        type="text"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="task title"
                        required
                        style="flex:2; min-width:200px; padding:8px 10px; border:1px solid #d1d5db; border-radius:6px;"
                    >

                    <select name="priority" style="padding:8px 10px; border:1px solid #d1d5db; border-radius:6px; padding-right:28px;">
                        <option value="low" @selected(old('priority') === 'low')>Low</option>
                        <option value="medium" @selected(old('priority', 'medium') === 'medium')>Medium</option>
                        <option value="high" @selected(old('priority') === 'high')>High</option>
                    </select>

                    <input
                        type="date"
                        name="due_date"
                        value="{{ old('due_date') }}"
                        style="padding:8px 10px; border:1px solid #d1d5db; border-radius:6px;"
                    >
                </div>

                <textarea
                    name="description"
                    rows="2"
                    placeholder="description(optionel)"
                    style="width:100%; padding:8px 10px; border:1px solid #d1d5db; border-radius:6px;"
                >{{ old('description') }}</textarea>

                @error('title')
                    <p style="color:#dc2626; font-size:13px; margin:0;">{{ $message }}</p>
                @enderror

                <div>
                    <button type="submit" style="padding:8px 16px; background:#2563eb; color:#fff; border:none; border-radius:6px; cursor:pointer;">
                        add task
                    </button>
                </div>
            </form>
        </div>
        @endif
        {{-- filter & search --}}
        <div style="background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:14px;">
            <form method="GET" action="{{ route('projects.show', $project) }}" style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="search in task title.."
                    style="flex:1; min-width:180px; padding:8px 10px; border:1px solid #d1d5db; border-radius:6px;"
                >

                <select name="status" style="padding:8px 10px; border:1px solid #d1d5db; border-radius:6px; padding-right:28px;">
                    <option value="">all status</option>
                    <option value="todo" @selected(request('status') === 'todo')>To Do</option>
                    <option value="in_progress" @selected(request('status') === 'in_progress')>In Progress</option>
                    <option value="done" @selected(request('status') === 'done')>Done</option>
                </select>

                <select name="priority" style="padding:8px 10px; border:1px solid #d1d5db; border-radius:6px; padding-right:28px;">
                    <option value="">all priority</option>
                    <option value="low" @selected(request('priority') === 'low')>Low</option>
                    <option value="medium" @selected(request('priority') === 'medium')>Medium</option>
                    <option value="high" @selected(request('priority') === 'high')>High</option>
                </select>

                <button type="submit" style="padding:8px 14px; background:#111827; color:#fff; border:none; border-radius:6px; cursor:pointer;">
                    submit
                </button>
                <a href="{{ route('projects.show', $project) }}" style="padding:8px 10px; color:#4b5563; text-decoration:none;">
                    reset
                </a>
            </form>
        </div>

        {{-- tasks list --}}
        <div style="display:flex; flex-direction:column; gap:12px;">
            <h3 style="font-weight:700; margin:0;">tasks ({{ $tasks->count() }})</h3>

            @forelse ($tasks as $task)
                <div style="background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:16px; display:flex; flex-direction:column; gap:12px;">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap;">
                        <div>
                            <strong style="font-size:16px;">{{ $task->title }}</strong>
                            <div style="font-size:13px; color:#4b5563; margin-top:4px;">
                                priority: {{ $task->priority }}
                                @if ($task->due_date)
                                    | due date: {{ $task->due_date }}
                                @endif
                            </div>
                            @if ($task->description)
                                <p style="font-size:14px; color:#374151; margin:8px 0 0;">{{ $task->description }}</p>
                            @endif
                        </div>
                        @if ($project->user_id === auth()->id())
                        <div style="display:flex; gap:8px; align-items:center;">
                            <form method="POST" action="{{ route('tasks.updateStatus', $task) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" style="padding:6px 8px; border:1px solid #d1d5db; border-radius:6px; padding-right:28px;">
                                    <option value="todo" @selected($task->status === 'todo')>To Do</option>
                                    <option value="in_progress" @selected($task->status === 'in_progress')>In Progress</option>
                                    <option value="done" @selected($task->status === 'done')>Done</option>
                                </select>
                            </form>

                            <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('delete the task?')" style="padding:6px 10px; background:#fee2e2; color:#991b1b; border:none; border-radius:6px; cursor:pointer;">
                                    delete
                                </button>
                            </form>
                        </div>
                    </div>
                    @endif
                    {{-- comments --}}
                    <div style="padding-top:10px; border-top:1px dashed #d1d5db; display:flex; flex-direction:column; gap:8px;">
                        <div style="font-size:13px; font-weight:700;">
                            comments({{ $task->comments->count() }})
                        </div>

                        @foreach ($task->comments as $comment)
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; background:#f9fafb; padding:8px 10px; border-radius:6px;">
                                <div style="font-size:13px;">
                                    <strong>{{ $comment->user->name }}:</strong>
                                    <span>{{ $comment->body }}</span>
                                </div>
                                @if ($comment->user_id === auth()->id() || $project->user_id === auth()->id())
                                <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:none; border:none; color:#dc2626; cursor:pointer; font-size:12px;">
                                        delete
                                    </button>
                                </form>
                                @endif
                            </div>
                        @endforeach

                        <form method="POST" action="{{ route('comments.store', $task) }}" style="display:flex; gap:6px;">
                            @csrf
                            <input
                                type="text"
                                name="body"
                                placeholder="write a comment"
                                required
                                style="flex:1; padding:7px 10px; border:1px solid #d1d5db; border-radius:6px;"
                            >
                            <button type="submit" style="padding:7px 12px; background:#374151; color:#fff; border:none; border-radius:6px; cursor:pointer;">
                                send
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div style="background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:20px; text-align:center; color:#6b7280;">
                    no tasks right now
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
