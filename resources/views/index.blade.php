@extends('layouts.app')

@section('content')

<!-- HEADER -->
<header class="header">
    <div class="header-images">
        @foreach($people as $p)
            <div class="img-box">
                <img src="{{ asset('image/'.$p['file']) }}" alt="{{ $p['name'] }}">
                <p>Roll No: {{ $p['roll'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="header-text">
        <h1>Welcome to GMCA Webpage</h1>
        <h3>Group No: 5</h3>
    </div>

    <div class="logo-box">
        <img src="{{ asset('image/logo.jpeg') }}" alt="College Logo">
    </div>
</header>

<!-- NAVIGATION -->
<nav class="navbar">
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('form') }}">Library Form</a>
    <a href="{{ route('calculator') }}">Calculator</a>
    <a href="{{ route('about') }}">About</a>
    <a href="{{ route('login') }}">Login</a>
    <a href="{{ route('register') }}">Register</a>
</nav>

<!-- PAGE CONTENT -->
<main class="main-content">
    @yield('page-content')
</main>

<!-- FOOTER -->
<footer class="footer">
    &copy; 2024 Government MCA College, Maninagar — All Rights Reserved.
</footer>

@endsection
