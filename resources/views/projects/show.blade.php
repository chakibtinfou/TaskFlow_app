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
</x-app-layout>

