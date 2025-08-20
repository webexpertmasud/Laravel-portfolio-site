@extends('layout')

@section('title', 'Projects')

@section('content')
<div class="text-center mb-5">
    <h1>My Projects</h1>
    <p class="lead">Here are some of the projects I have worked on recently.</p>
</div>

<div class="row row-cols-1 row-cols-md-2 g-4">
    <!-- Dummy Project 1 -->
    <div class="col">
        <div class="card h-100 p-3">
            <h5 class="card-title">Project One</h5>
            <p class="card-text">A brief description of Project One. Built with Laravel and Bootstrap.</p>
        </div>
    </div>

    <!-- Dummy Project 2 -->
    <div class="col">
        <div class="card h-100 p-3">
            <h5 class="card-title">Project Two</h5>
            <p class="card-text">A brief description of Project Two. Focused on responsive design.</p>
        </div>
    </div>

    <!-- Dummy Project 3 -->
    <div class="col">
        <div class="card h-100 p-3">
            <h5 class="card-title">Project Three</h5>
            <p class="card-text">A brief description of Project Three. Developed using Laravel Blade templates.</p>
        </div>
    </div>

    <!-- Dummy Project 4 -->
    <div class="col">
        <div class="card h-100 p-3">
            <h5 class="card-title">Project Four</h5>
            <p class="card-text">A brief description of Project Four. Clean code and modern UI design.</p>
        </div>
    </div>
</div>

<!-- Dummy spacer to push footer down -->
<div style="height: 50px;"></div>

<!-- Button -->
<div class="text-center mt-4">
    <a href="/contact" class="btn btn-primary btn-lg">Contact Me for Collaboration</a>
</div>
@endsection
