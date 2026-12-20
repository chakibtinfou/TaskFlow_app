<x-app-layout>
    <x-slot name="header">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
            <h2 style="font-weight:700; font-size:20px; margin:0;">Dashboard — TaskFlow</h2>
            <a href="{{ route('projects.index') }}" style="padding:8px 14px; background:#111827; color:#fff; border-radius:6px; text-decoration:none;">
                projects show
            </a>
        </div>
    </x-slot>

    <div style="max-width:1100px; margin:24px auto; padding:0 16px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(160px, 1fr)); gap:12px; margin-bottom:24px;">
            <div style="background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:16px;">
                <div style="font-size:13px; color:#6b7280;">projects</div>
                <div style="font-size:26px; font-weight:700; margin-top:4px;">{{ $projectsCount }}</div>
            </div>
            <div style="background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:16px;">
                <div style="font-size:13px; color:#6b7280;">tasks total</div>
                <div style="font-size:26px; font-weight:700; margin-top:4px;">{{ $totalTasks }}</div>
            </div>
            <div style="background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:16px;">
                <div style="font-size:13px; color:#6b7280;">To Do</div>
                <div style="font-size:26px; font-weight:700; margin-top:4px;">{{ $todoCount }}</div>
            </div>
            <div style="background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:16px;">
                <div style="font-size:13px; color:#6b7280;">In Progress</div>
                <div style="font-size:26px; font-weight:700; margin-top:4px;">{{ $inProgressCount }}</div>
            </div>
            <div style="background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:16px;">
                <div style="font-size:13px; color:#6b7280;">Done</div>
                <div style="font-size:26px; font-weight:700; margin-top:4px;">{{ $doneCount }}</div>
            </div>
            <div style="background:#fff; border:1px solid #fecaca; border-radius:10px; padding:16px;">
                <div style="font-size:13px; color:#b91c1c;">late</div>
                <div style="font-size:26px; font-weight:700; color:#b91c1c; margin-top:4px;">{{ $overdueCount }}</div>
            </div>
        </div>

        <div style="background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:18px;">
            <h3 style="font-weight:700; margin:0 0 12px;">recent tasks</h3>
            @forelse ($recentTasks as $task)
                <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; padding:10px 0; border-bottom:1px solid #f3f4f6; flex-wrap:wrap;">
                    <div>
                        <strong>{{ $task->title }}</strong>
                        <div style="font-size:13px; color:#6b7280;">
                            project: <a href="{{ route('projects.show', $task->project) }}" style="color:#2563eb; text-decoration:none;">{{ $task->project->title }}</a>
                        </div>
                    </div>
                    <span style="font-size:12px; padding:4px 10px; border-radius:999px; background:#f3f4f6;">
                        {{ $task->status }} · {{ $task->priority }}
                    </span>
                </div>
            @empty
                <p style="color:#6b7280; margin:0;">no tasks.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
