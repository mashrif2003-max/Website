<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'E-Learning Hub')</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
        background-color: #f5f7fb;
        color: #111827;
    }

    main {
        min-height: 80vh;
    }

    .card {
        border-radius: 14px;
        border: none;
        box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 30px rgba(0,0,0,0.12);
    }

    .card-header {
        background: #ffffff;
        font-weight: 600;
    }

    h1, h2, h3, h4 {
        font-weight: 600;
        color: #1f2937;
    }

    .btn {
        transition: transform 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .btn:active {
        transform: translateY(0);
        box-shadow: 0 4px 10px rgba(0,0,0,0.12);
    }

    .btn-primary {
        background-color: #4f46e5;
        border-color: #4f46e5;
    }

    .btn-primary:hover {
        background-color: #4338ca;
        border-color: #4338ca;
    }
  </style>
</head>

<body>
  @include('partials.navbar')

  <main class="py-4">
    @if(session('success'))
      <div class="container">
        <div class="alert alert-success">{{ session('success') }}</div>
      </div>
    @endif

    @yield('content')
  </main>

  @include('partials.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
