<nav class="navbar navbar-expand-lg navbar-dark shadow-sm"
     style="background: linear-gradient(90deg, #4b0082, #7b1fa2);">
  <div class="container">

    <!-- Logo + Title -->
    <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
        <img src="/images/logo.png" alt="Logo"
             style="height:38px; width:auto; margin-right:10px; border-radius:6px;">
        <span class="fw-bold fs-4">E-Learning Hub</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">

      <!-- Left navigation -->
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('courses.index') ? 'active fw-bold' : '' }}"
             href="{{ route('courses.index') }}">
             Courses
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('contact') ? 'active fw-bold' : '' }}"
             href="{{ route('contact') }}">
             Contact
          </a>
        </li>
      </ul>

      <!-- Right navigation -->
      <ul class="navbar-nav ms-auto">

        @guest
            <li class="nav-item">
              <a class="nav-link" href="{{ route('login') }}">Login</a>
            </li>

            <li class="nav-item ms-lg-2">
              <a class="btn btn-warning text-dark px-3 py-1 mt-1 mt-lg-0"
                 style="border-radius:6px;"
                 href="{{ route('register') }}">
                 Register
              </a>
            </li>

        @else

            @if(auth()->user()->role === 'admin')
              <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/*') ? 'active fw-bold' : '' }}"
                   href="{{ route('admin.courses.index') }}">
                   Admin
                </a>
              </li>
            @endif

            <li class="nav-item d-flex align-items-center">
              <span class="nav-link">Hello, {{ auth()->user()->name }}</span>
            </li>

            <li class="nav-item">
              <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-link nav-link text-danger fw-bold"
                        style="padding:0;">
                        Logout
                </button>
              </form>
            </li>

        @endguest

      </ul>

    </div>
  </div>
</nav>
