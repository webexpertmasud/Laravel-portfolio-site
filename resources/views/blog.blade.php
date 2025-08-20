@extends('layout')

@section('title', 'Blog')

@section('content')
<div class="text-center mb-5">
    <h1>Blog</h1>
    <p class="lead">Read some of my latest articles and updates.</p>
</div>

<div class="row g-4">
    <!-- Dummy Blog Post 1 -->
    <div class="col-12">
        <div class="card p-3">
            <h5 class="card-title">Blog Post One</h5>
            <p class="card-text">
                This is a summary of my first blog post. It covers topics related to Laravel, web development, and best practices.
            </p>
        </div>
    </div>

    <!-- Dummy Blog Post 2 -->
    <div class="col-12">
        <div class="card p-3">
            <h5 class="card-title">Blog Post Two</h5>
            <p class="card-text">
                This blog post explains how to build responsive web applications using modern CSS and Bootstrap techniques.
            </p>
        </div>
    </div>

    <!-- Dummy Blog Post 3 -->
    <div class="col-12">
        <div class="card p-3">
            <h5 class="card-title">Blog Post Three</h5>
            <p class="card-text">
                Tips and tricks for optimizing Laravel performance and structuring your Blade templates efficiently.
            </p>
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
