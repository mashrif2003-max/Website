@extends("layouts.app")

@section("title", "Courses")

@section("content")

<!-- HERO SECTION -->
<section style="background: linear-gradient(135deg, #4f46e5, #6366f1); color: white;">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h1 class="display-5 fw-bold mb-3">
                    Learn New Skills Online
                </h1>

                <p class="lead mb-4">
                    High-quality courses designed to help you grow your skills
                    and track your progress step by step.
                </p>

                @guest
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg me-2">
                        Get Started
                    </a>
                @else
                    <a href="#courses" class="btn btn-light btn-lg">
                        Browse Courses
                    </a>
                @endguest
            </div>
        </div>
    </div>
</section>

<!-- ABOUT US SECTION -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-7">
                <h2 class="fw-bold mb-3">About E-Learning Hub</h2>

                <p class="text-muted">
                    E-Learning Hub is a community-driven learning platform built
                    to make education simple, accessible, and practical for everyone.
                </p>

                <p class="text-muted">
                    Learners can explore courses, complete lessons, and track their
                    progress step by step, while administrators manage content
                    through a secure admin panel.
                </p>
            </div>

            <div class="col-md-5 text-center">
                <img src="/images/about.png"
                     alt="About us"
                     class="img-fluid rounded shadow"
                     style="max-height:260px;">
            </div>
        </div>
    </div>
</section>

<!-- 🔥 QUOTE OF THE DAY (EXTERNAL API – CLIENT SIDE) -->
<section class="py-5" style="background:#f1f5f9;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="card p-4 text-center">
                    <h5 class="fw-bold mb-3">Quote of the Day</h5>

                    <blockquote class="blockquote mb-0">
                        <p id="quote-text" class="mb-2 text-muted">
                            Loading motivation...
                        </p>
                        <footer id="quote-author" class="blockquote-footer mt-2"></footer>
                    </blockquote>

                </div>

            </div>
        </div>
    </div>
</section>

<!-- COURSES LIST -->
<section id="courses" style="background:#f8fafc;">
    <div class="container py-5">

        <h2 class="mb-4 fw-bold text-dark">Available Courses</h2>

        @if($courses->count())
            <div class="row">
                @foreach($courses as $course)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm border-0 rounded-4">
                            <div class="card-body d-flex flex-column">

                                <h5 class="card-title text-dark">
                                    {{ $course->title }}
                                </h5>

                                <p class="card-text text-muted text-truncate">
                                    {{ $course->description }}
                                </p>

                                <a href="{{ route('courses.show', $course->id) }}"
                                   class="mt-auto btn btn-primary w-100 py-2 rounded-3">
                                    Open course
                                </a>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted">No courses available.</p>
        @endif

    </div>
</section>

<!-- ✅ API SCRIPT -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    fetch("https://api.quotable.io/random?maxLength=120")
        .then(response => response.json())
        .then(data => {
            document.getElementById("quote-text").innerText = `“${data.content}”`;
            document.getElementById("quote-author").innerText = `— ${data.author}`;
        })
        .catch(error => {
            console.error("Quote API error:", error);
            document.getElementById("quote-text").innerText =
                "Learning never exhausts the mind.";
            document.getElementById("quote-author").innerText = "— Leonardo da Vinci";
        });
});
</script>


@endsection
