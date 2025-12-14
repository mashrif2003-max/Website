<footer class="mt-5" style="background:#111827; color:#e5e7eb;">
  <div class="container py-4">

    <div class="row gy-4">

      <!-- Brand -->
      <div class="col-md-4">
        <div class="d-flex align-items-center mb-2">
          <img src="/images/logo.png" alt="Logo" style="height:36px; margin-right:10px;">
          <span class="fw-bold fs-5">E-Learning Hub</span>
        </div>
        <p class="small text-muted">
          Learn new skills, track your progress, and grow your knowledge —
          all in one place.
        </p>
      </div>

      <!-- Links -->
      <div class="col-md-4">
        <h6 class="fw-bold mb-3">Quick Links</h6>
        <ul class="list-unstyled small">
          <li><a href="{{ route('courses.index') }}" class="text-decoration-none text-light">Courses</a></li>
          <li><a href="{{ route('contact') }}" class="text-decoration-none text-light">Contact</a></li>
          @auth
            <li><a href="{{ route('dashboard') }}" class="text-decoration-none text-light">Dashboard</a></li>
          @endauth
        </ul>
      </div>

      <!-- Contact -->
      <div class="col-md-4">
        <h6 class="fw-bold mb-3">Contact</h6>
        <p class="small mb-1">📧 support@elearninghub.test</p>
        <p class="small mb-0">© {{ date('Y') }} E-Learning Hub</p>
      </div>

    </div>

  </div>
</footer>
