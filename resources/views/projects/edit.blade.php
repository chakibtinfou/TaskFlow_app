<x-app-layout>
    <x-slot name="header">
        <h2>edit the project</h2>
    </x-slot>

    <div style="max-width:700px; margin:24px auto; padding:0 16px;">
        <form method="POST" action="{{ route('projects.update', $project) }}" style="background:#fff; padding:20px; border-radius:8px; border:1px solid #e5e7eb;">
            @csrf
            @method('PUT')

            <div style="margin-bottom:14px;">
                <label for="title" style="display:block; margin-bottom:6px;">title</label>
                <input id="title" name="title" type="text" value="{{ old('title', $project->title) }}" required style="width:100%; padding:8px;">
                @error('title')
                    <p style="color:#dc2626; font-size:14px; margin-top:4px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom:14px;">
                <label for="description" style="display:block; margin-bottom:6px;">description</label>
                <textarea id="description" name="description" rows="4" style="width:100%; padding:8px;">{{ old('description', $project->description) }}</textarea>
                @error('description')
                    <p style="color:#dc2626; font-size:14px; margin-top:4px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="display:flex; gap:12px;">
                <button type="submit">update</button>
                <a href="{{ route('projects.show', $project) }}">return</a>
            </div>
        </form>
    </div>
</x-app-layout>
