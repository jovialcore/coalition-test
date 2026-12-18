@extends('layouts.app')

@section('content')
    <h2>Edit task</h2>

    <form method="POST" action="{{ route('tasks.update', $task) }}" class="inline-form">
        @csrf
        @method('PUT')
        <input type="text" name="name" value="{{ old('name', $task->name) }}" required>
        <button type="submit">Save</button>
        <a href="{{ route('tasks.index', ['project' => $task->project_id]) }}">Cancel</a>
    </form>

    @error('name')
        <p class="error">{{ $message }}</p>
    @enderror
@endsection
