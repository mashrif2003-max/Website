@extends('layouts.app')

@section('title','Register')

@section('content')

{{-- Page-specific wrapper class so styles don't leak --}}
<body class="register-page">

<style>
/* ------- PAGE BACKGROUND (ONLY REGISTER PAGE) ------- */
.register-page {
  background: radial-gradient(circle at 10% 20%, rgba(255,255,255,0.03), transparent 10%),
              radial-gradient(circle at 90% 80%, rgba(255,255,255,0.02), transparent 10%),
              linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
  min-height: 100vh;
  color: #eef2ff;
  background-attachment: fixed;
  position: relative;
}

.register-page::before {
  content:'';
  position: fixed;
  inset:0;
  background-image: url('/images/bg.jpg'); /* optional */
  background-size: cover;
  background-position: center;
  opacity: 0.12;
  filter: blur(6px) saturate(110%);
  z-index: 0;
}

/* container wrapper */
.auth-wrap {
  position: relative;
  z-index: 1;
  min-height: 70vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px 0;
}

/* GLASS CARD */
.glass {
  width: 100%;
  max-width: 520px;
  background: rgba(255,255,255,0.08);
  border-radius: 15px;
  box-shadow: 0 8px 30px rgba(0,0,0,0.4);
  backdrop-filter: blur(10px) saturate(130%);
  border: 1px solid rgba(255,255,255,0.10);
  padding: 28px;
  color: #f8fafc;
  transition: 0.18s ease;
}
.glass:hover { transform: translateY(-3px); }

/* BRAND */
.brand { display:flex; align-items:center; gap:12px; margin-bottom:18px; }
.brand img { height:38px; border-radius:6px; }
.brand .title { font-weight:700; font-size:1.05rem; }

/* inputs */
.form-control {
  background: rgba(255,255,255,0.10);
  color: #fff;
  border: 1px solid rgba(255,255,255,0.2);
}
.form-control::placeholder { color: rgba(255,255,255,0.5); }
.form-control:focus { border-color:#7c3aed; box-shadow:none; }

/* primary button */
.btn-primary {
  background: linear-gradient(90deg,#7c3aed,#06b6d4);
  border: none;
  padding: 10px;
  font-weight: 600;
}

.text-muted { color: rgba(255,255,255,0.8) !important; }

/* small bottom row */
.alt-row { display:flex; justify-content:space-between; align-items:center; margin-top:14px; font-size:0.95rem; }

@media (max-width:480px){
  .glass{padding:18px;}
  .brand .title{font-size:0.95rem;}
}
</style>

<div class="auth-wrap">
  <div class="glass">
    <div class="brand">
      <img src="/images/logo.png" onerror="this.style.display='none'">
      <div>
        <div class="title">E-Learning Hub</div>
        <div class="text-muted" style="font-size:0.85rem;">Create your account</div>
      </div>
    </div>

    <form method="POST" action="{{ route('register') }}">
      @csrf

      <div class="mb-3">
        <label class="form-label">Name</label>
        <input name="name" type="text" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name') }}" required autofocus>
        @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input name="email" type="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email') }}" required>
        @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control @error('password') is-invalid @enderror" required>
        @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input name="password_confirmation" type="password" class="form-control" required>
      </div>

      <div class="d-grid mt-3">
        <button class="btn btn-primary">Create account</button>
      </div>

      <div class="alt-row">
        <div class="text-muted">By creating an account you agree to our terms.</div>
        <a href="{{ route('login') }}" style="color:#dbeafe;">Already have an account?</a>
      </div>
    </form>
  </div>
</div>

@endsection
