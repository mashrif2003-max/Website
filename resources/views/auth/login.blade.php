@extends('layouts.app')

@section('title','Login')

@section('content')
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">

      <div class="card p-4">
        <h4 class="mb-3 text-center">Login</h4>

        <form method="POST" action="{{ route('login') }}">
          @csrf

          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required autofocus>
          </div>

          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <button class="btn btn-primary w-100">Login</button>

          <!-- 🔽 LINKS -->
          <div class="d-flex justify-content-between mt-3 small">
            @if (Route::has('password.request'))
              <a href="{{ route('password.request') }}">
                Forgot password?
              </a>
            @endif

            <a href="{{ route('register') }}">
              Create account
            </a>
          </div>

        </form>

      </div>

    </div>
  </div>
</div>
@endsection
