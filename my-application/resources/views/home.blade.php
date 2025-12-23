@extends('layouts.app')

@section('content')

<!-- Hero Section -->
<div class="p-5 mb-5 text-white rounded shadow"
     style="background: linear-gradient(135deg, #0d6efd, #0a58ca);">
    <h1 class="display-5 fw-bold">Welcome to TechNova Solutions</h1>
    <p class="fs-5 mt-3">
        We provide modern digital solutions to help businesses grow,
        innovate, and succeed in the digital world.
    </p>

    <div class="mt-4">
        @guest
            <a href="/register" class="btn btn-light btn-lg me-2">Get Started</a>
            <a href="/login" class="btn btn-outline-light btn-lg">Login</a>
        @endguest

        @auth
            <a href="/dashboard" class="btn btn-success btn-lg">Go to Dashboard</a>
        @endauth
    </div>
</div>

<!-- Services Section -->
<h2 class="text-center fw-bold mb-4">Our Services</h2>

<div class="row g-4 text-center">
    <div class="col-md-4">
        <div class="card shadow h-100">
            <div class="card-body">
                <h5 class="card-title">Web Development</h5>
                <p class="card-text">
                    Custom, secure, and scalable web applications using
                    modern frameworks like Laravel.
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow h-100">
            <div class="card-body">
                <h5 class="card-title">Database Management</h5>
                <p class="card-text">
                    Reliable MySQL database solutions with optimized
                    performance and data security.
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow h-100">
            <div class="card-body">
                <h5 class="card-title">Authentication Systems</h5>
                <p class="card-text">
                    Secure login, registration, and role-based access
                    control for business applications.
                </p>
            </div>
        </div>
    </div>
</div>

@endsection
