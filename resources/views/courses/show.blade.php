@extends("layouts.app")

@section("title", $course->title)

@section("content")
<div class="container py-4">

    <a href="{{ route('courses.index') }}" class="btn btn-link mb-3">
        &larr; Back to courses
    </a>

    <!-- Course Info -->
    <div class="card mb-4 shadow-sm border-0 rounded-4">
        <div class="card-body">
            <h2 class="fw-bold text-dark">{{ $course->title }}</h2>
            <p class="text-muted mb-0">{{ $course->description }}</p>
        </div>
    </div>

    <h4 class="mb-3 fw-semibold">Lessons</h4>

    @if($course->lessons->count())
        <div class="accordion" id="lessonsAccordion">
            @foreach($course->lessons as $lesson)
                <div class="card mb-2 border-0 shadow-sm rounded-3">

                    <div class="card-header bg-white" id="heading{{ $lesson->id }}">
                        <div class="d-flex justify-content-between align-items-center">

                            <button class="btn btn-link text-decoration-none text-dark fw-medium"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapse{{ $lesson->id }}">
                                {{ $lesson->order }}. {{ $lesson->title }}
                            </button>

                            <div>
                                @auth
                                    @php
                                        $completed = auth()->user()
                                            ->completedLessons
                                            ->contains('id', $lesson->id);
                                    @endphp

                                    @if($completed)
                                        <span class="badge bg-success">Completed</span>
                                    @else
                                        <form method="POST"
                                              action="{{ route('lessons.complete', $lesson->id) }}"
                                              class="d-inline">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-success">
                                                Mark complete
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">
                                        Login to track progress
                                    </span>
                                @endauth
                            </div>

                        </div>
                    </div>

                    <div id="collapse{{ $lesson->id }}"
                         class="collapse"
                         data-bs-parent="#lessonsAccordion">
                        <div class="card-body text-dark">
                            {!! nl2br(e($lesson->content)) !!}
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted">No lessons for this course yet.</p>
    @endif

</div>
@endsection
