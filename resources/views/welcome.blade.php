@extends('layouts.app')

@section('content')
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">GMCA</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="/form">Library Form</a></li>
            <li class="nav-item"><a class="nav-link" href="/calculator">Calculator</a></li>
            <li class="nav-item"><a class="nav-link" href="/register">Register</a></li>
        </ul>
    </div>
</nav>

<div class="container mt-4">
    <h2>Welcome to GMCA Webpage</h2>
    <p>Group No : 5</p>
</div>
@endsection
