@extends('layout')

@section('title', 'Home')

@section('content')
<div class="text-center">
    <h1>Welcome to My Portfolio</h1>
    <p class="lead">I am a Laravel Developer passionate about building modern web applications.</p>

    <!-- Dummy content to push footer down -->
    <div style="height: 300px;"></div>

    <!-- Example Button Section -->
    <a href="/projects" class="btn btn-primary btn-lg">View My Projects</a>
</div>
@endsection
