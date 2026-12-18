@extends('layouts.app')

@section('content')
    <section class="toolbar">
        @if ($projects->isNotEmpty())
            <form method="GET" action="{{ route('tasks.index') }}">
                <label for="project">Project</label>
                <select id="project" name="project" onchange="this.form.submit()">
                    @foreach ($projects as $option)
                        <option value="{{ $option->id }}" @selected($option->is($project))>{{ $option->name }}</option>
                    @endforeach
                </select>
            </form>
        @endif

        <form method="POST" action="{{ route('projects.store') }}" class="inline-form">
            @csrf
            <input type="text" name="name" placeholder="New project" required>
            <button type="submit">Add project</button>
        </form>
    </section>

    @error('name', 'project')
        <p class="error">{{ $message }}</p>
    @enderror

    @if ($project)
        <form method="POST" action="{{ route('tasks.store') }}" class="inline-form">
            @csrf
            <input type="hidden" name="project_id" value="{{ $project->id }}">
            <input type="text" name="name" placeholder="New task" required>
            <button type="submit">Add task</button>
        </form>

        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror

        <ul id="task-list" class="task-list" data-reorder-url="{{ route('api.tasks.reorder') }}" data-project="{{ $project->id }}">
            @forelse ($tasks as $task)
                <li class="task" data-id="{{ $task->id }}">
                    <span class="priority">{{ $task->priority }}</span>
                    <span class="name">{{ $task->name }}</span>
                    <small class="date">{{ $task->created_at->diffForHumans() }}</small>
                    <a href="{{ route('tasks.edit', $task) }}">Edit</a>
                    <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="link danger" onclick="return confirm('Delete this task?')">Delete</button>
                    </form>
                </li>
            @empty
                <li class="empty">No tasks in this project yet.</li>
            @endforelse
        </ul>
    @else
        <p class="empty">Create a project to start adding tasks.</p>
    @endif
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.min.js"></script>
    <script src="{{ asset('js/tasks.js') }}"></script>
@endpush
