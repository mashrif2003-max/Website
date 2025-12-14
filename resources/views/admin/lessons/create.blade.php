@extends('layouts.app')

@section('title', 'Create Lesson — ' . ($course->title ?? 'Course'))

@section('content')
<div class="container py-4">
    <h1 class="h4 mb-3">Create Lesson for: {{ $course->title ?? '—' }}</h1>

    <form method="POST" action="{{ route('admin.courses.lessons.store', $course->id) }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" value="{{ old('title') }}" class="form-control" required>
            @error('title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" rows="6" class="form-control">{{ old('content') }}</textarea>
            @error('content') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Order</label>
            <input name="order" type="number" value="{{ old('order', 0) }}" class="form-control">
            @error('order') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-primary">Create Lesson</button>
        <a href="{{ route('admin.courses.lessons.index', $course->id) }}" class="btn btn-link">Cancel</a>
    </form>
</div>
@endsection
