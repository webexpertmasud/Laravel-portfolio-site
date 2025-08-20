@extends('layout')

@section('content')
    <h1>Contact Me</h1>
    <form>
        <label>Name:</label><br>
        <input type="text"><br>
        <label>Email:</label><br>
        <input type="email"><br>
        <label>Message:</label><br>
        <textarea></textarea><br>
        <button type="submit">Send</button>
    </form>
@endsection
