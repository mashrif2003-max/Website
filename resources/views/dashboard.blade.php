@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Dashboard</h1>

    <div class="row g-4">
        <!-- Account card -->
        <div class="col-md-6">
            <div class="card p-4">
                <h5 class="mb-2">Account</h5>
                <p class="mb-1">
                    Signed in as <strong>{{ auth()->user()->name }}</strong>
                </p>
                <p class="text-muted small mb-0">
                    {{ auth()->user()->email }}
                </p>
            </div>
        </div>

        <!-- Quick actions -->
        <div class="col-md-6">
            <div class="card p-4">
                <h5 class="mb-3">Quick Actions</h5>

                <div class="d-grid gap-2">
                    <a href="{{ route('courses.index') }}"
                       class="btn btn-primary">
                        Browse courses
                    </a>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.courses.index') }}"
                           class="btn btn-outline-primary">
                            Manage courses
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
