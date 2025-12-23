@extends('layouts.app')

@section('content')

<!-- About Header -->
<div class="bg-light p-5 rounded shadow mb-5">
    <h2 class="fw-bold text-center">About TechNova Solutions</h2>
    <p class="fs-5 mt-3 text-center">
        TechNova Solutions is a technology-driven company focused on
        delivering high-quality digital products for modern businesses.
    </p>
</div>

<!-- Company Info -->
<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow h-100">
            <div class="card-body">
                <h4 class="card-title">Our Mission</h4>
                <p class="card-text mt-2">
                    To empower businesses with efficient, secure, and scalable
                    software solutions that improve productivity and growth.
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow h-100">
            <div class="card-body">
                <h4 class="card-title">Our Vision</h4>
                <p class="card-text mt-2">
                    To become a trusted technology partner by delivering
                    innovative solutions using modern frameworks and tools.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Technologies -->
<hr class="my-5">

<h3 class="fw-bold text-center mb-4">Technologies We Use</h3>

<div class="row text-center g-4">
    <div class="col-md-3">
        <div class="card shadow h-100">
            <div class="card-body">
                <h5>Laravel</h5>
                <p class="small">
                    MVC framework for clean, maintainable backend development.
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow h-100">
            <div class="card-body">
                <h5>MySQL</h5>
                <p class="small">
                    Secure and reliable relational database system.
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow h-100">
            <div class="card-body">
                <h5>Bootstrap</h5>
                <p class="small">
                    Responsive and modern UI design framework.
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow h-100">
            <div class="card-body">
                <h5>Authentication</h5>
                <p class="small">
                    Secure user login and registration system.
                </p>
            </div>
        </div>
    </div>
</div>

@endsection
