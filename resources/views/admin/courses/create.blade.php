@extends('layouts.app')

@section('content')
<div class="container py-4">
  <h1>Create Course</h1>

  <form method="POST" action="{{ route('admin.courses.store') }}">
    @csrf

    <div class="mb-3">
      <label class="form-label">Title</label>
      <input name="title" class="form-control" required value="{{ old('title') }}">
      @error('title') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
    </div>

    <div class="form-check mb-3">
      <input type="checkbox" name="published" value="1" class="form-check-input" id="published" {{ old('published') ? 'checked' : '' }}>
      <label class="form-check-label" for="published">Published</label>
    </div>

    <button class="btn btn-primary">Create</button>
  </form>
</div>
@endsection
