@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>Edit Lesson: {{ $lesson->title }}</h1>

    <form method="POST" action="{{ route('admin.courses.lessons.update', [$course->id, $lesson->id]) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" class="form-control" value="{{ $lesson->title }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" rows="5" class="form-control">{{ $lesson->content }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Order</label>
            <input name="order" type="number" class="form-control" value="{{ $lesson->order }}">
        </div>

        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
