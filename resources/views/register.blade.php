@extends('layouts.app')

<link rel="stylesheet" href="{{ asset('css/form.css') }}">

@section('content')

<div style="padding:40px 0; background:#fffaf0;">

    <div class="container_fome">
        <h3>User Registration Form</h3>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div style="color:red; margin-bottom:15px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <label>Full Name</label>
            <input type="text" name="fullname" placeholder="Enter full name" value="{{ old('fullname') }}">

            <label>Email</label>
            <input type="email" name="email" placeholder="Enter email" value="{{ old('email') }}">

            <label>Mobile Number</label>
            <input type="text" name="mobile" maxlength="10" placeholder="Enter mobile number" value="{{ old('mobile') }}">

            <label>Create Password</label>
            <input type="password" name="password" placeholder="Enter password">

            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" placeholder="Re-enter password">

            <div style="text-align:center">
                <button type="submit">Register</button>
                <button type="reset">Clear</button>
            </div>

        </form>
    </div>

</div>

@endsection
