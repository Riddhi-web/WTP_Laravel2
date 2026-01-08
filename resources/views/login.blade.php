@extends('layouts.app')
<link rel="stylesheet" href="{{ asset('css/login.css') }}">

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <h3>Login</h3>

        <form method="POST" action="/login">
            @csrf

            <label>Email</label>
            <input type="email" name="email"
                   value="{{ session('email') ?? old('email') }}">

            <label>Password</label>
            <input type="password" name="password">

            <button type="submit">Login</button>
        </form>

        @if ($errors->any())
            <script>
                alert("{{ $errors->first() }}");
            </script>
        @endif

        @if (session('success'))
            <script>
                alert("{{ session('success') }}");
            </script>
        @endif

    </div>
</div>
@endsection
