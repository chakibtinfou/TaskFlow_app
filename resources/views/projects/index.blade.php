<x-app-layout>
    <x-slot name="header">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h2>projects</h2>
            <a href="{{ route('projects.create') }}">+ new project</a>
        </div>
    </x-slot>

    <div style="max-width:900px; margin:24px auto; padding:0 16px;">
        @if (session('success'))
            <div style="background:#dcfce7; color:#166534; padding:12px; border-radius:6px; margin-bottom:16px;">
                {{ session('success') }}
            </div>
        @endif

        @forelse ($projects as $project)
            <div style="border:1px solid #e5e7eb; border-radius:8px; padding:16px; margin-bottom:12px; background:#fff;">
                <h3 style="font-size:18px; font-weight:bold;">{{ $project->title }}</h3>
                <p style="color:#4b5563; margin:6px 0 12px;">
                    {{ \Illuminate\Support\Str::limit($project->description, 140) ?: 'without description' }}
                </p>

                <div style="display:flex; gap:12px; align-items:center;">
                    <a href="{{ route('projects.show', $project) }}">Show</a>
                    <a href="{{ route('projects.edit', $project) }}">Edit</a>

                    <form method="POST" action="{{ route('projects.destroy', $project) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('you want to delete this project?')">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <p>no project exists.create your first one!.</p>
        @endforelse
    </div>
</x-app-layout>