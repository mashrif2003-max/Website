@extends('layouts.app')

@section('title','Admin - Courses')

@section('content')
<div class="container py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Manage Courses</h1>
            <p class="text-muted mb-0">
                Total courses: <strong>{{ $courses->total() }}</strong>
            </p>
        </div>

        <a href="{{ route('admin.courses.create') }}"
           class="btn btn-primary">
            + Create Course
        </a>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="70">ID</th>
                        <th>Title</th>
                        <th width="120">Status</th>
                        <th width="220" class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>

                            <td>
                                <strong>{{ $course->title }}</strong>
                            </td>

                            <td>
                                @if($course->published)
                                    <span class="badge bg-success">Published</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </td>

                            <td class="text-end">
                                <a href="{{ route('admin.courses.edit', $course->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Edit
                                </a>

                                <a href="{{ route('admin.courses.lessons.index', $course->id) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    Lessons
                                </a>

                                <form action="{{ route('admin.courses.destroy', $course->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Delete this course?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                No courses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $courses->links() }}
    </div>

</div>
@endsection
