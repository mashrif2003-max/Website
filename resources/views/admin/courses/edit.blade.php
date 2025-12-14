@extends('layouts.app')

@section('title','Edit Course')

@section('content')
<div class="container py-4">
    <h1>Edit Course</h1>

    <form method="POST" action="{{ route('admin.courses.update', $course->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input
                type="text"
                name="title"
                class="form-control"
                value="{{ old('title', $course->title) }}"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea
                name="description"
                class="form-control"
                rows="4"
            >{{ old('description', $course->description) }}</textarea>
        </div>

        <div class="form-check mb-3">
            <input
                type="checkbox"
                name="published"
                value="1"
                class="form-check-input"
                id="published"
                {{ $course->published ? 'checked' : '' }}
            >
            <label class="form-check-label" for="published">
                Published
            </label>
        </div>

        <button class="btn btn-primary">Save Changes</button>
        <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary ms-2">
            Cancel
        </a>
    </form>
</div>
@endsection
