@extends('layout')

@section('title', 'About')

@section('content')
<div class="text-center">
    <h1>About Me</h1>
    <p class="lead">
        Hi! I am John Doe, a passionate Laravel Developer with experience in building modern web applications.
        I love creating clean, responsive, and user-friendly websites.
    </p>

    <!-- Dummy content to push footer down -->
    <div style="height: 300px;"></div>

    <!-- Example Button -->
    <a href="/projects" class="btn btn-primary btn-lg">See My Projects</a>
</div>
@endsection
