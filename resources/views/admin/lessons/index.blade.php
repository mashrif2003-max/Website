@extends('layouts.app')

@section('title', 'Manage Lessons — ' . ($course->title ?? 'Course'))

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4">Lessons for: {{ $course->title }}</h1>
        <div>
            <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary me-2">Back to Courses</a>
            <a href="{{ route('admin.courses.lessons.create', $course->id) }}" class="btn btn-primary">Create Lesson</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
    @endif

    @if ($lessons->count())
        <table class="table table-striped">
            <thead>
                <tr>
                    <th width="60">ID</th>
                    <th>Order</th>
                    <th>Title</th>
                    <th>Created</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($lessons as $lesson)
                    <tr>
                        <td>{{ $lesson->id }}</td>
                        <td>{{ $lesson->order }}</td>
                        <td>{{ $lesson->title }}</td>
                        <td>{{ $lesson->created_at ? $lesson->created_at->format('Y-m-d') : '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.courses.lessons.edit', [$course->id, $lesson->id]) }}" class="btn btn-sm btn-outline-primary">Edit</a>

                            <form action="{{ route('admin.courses.lessons.destroy', [$course->id, $lesson->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this lesson?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info">No lessons yet. Click <strong>Create Lesson</strong> to add one.</div>
    @endif
</div>
@endsection
