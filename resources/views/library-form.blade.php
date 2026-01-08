@extends('layouts.app')

<link rel="stylesheet" href="{{ asset('css/plain-page.css') }}">
<link rel="stylesheet" href="{{ asset('css/form.css') }}">

@section('content')

<div class="page-plain">

    <div class="container_fome">
        <h3>Library Book Issue Form</h3>
@if ($errors->any())
    <div style="color:red; margin-bottom:15px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <form method="POST" action="/library-form">
            @csrf

            {{-- USER DETAILS (AUTO-FILLED, NOT SAVED SEPARATELY) --}}
            <label>User ID</label>
            <input type="text" value="{{ auth()->id() }}" readonly>

            <label>User Name</label>
            <input type="text" value="{{ auth()->user()->fullname }}" readonly>

            <label>Mobile No</label>
            <input type="text" value="{{ auth()->user()->mobile }}" readonly>

            <label>User Email</label>
            <input type="email" value="{{ auth()->user()->email }}" readonly>

            {{-- BOOK DETAILS --}}
            <label>Book ID</label>
            <input type="text" name="book_id" placeholder="Enter Book ID">

            <label>Book Name</label>
            <input type="text" name="book_name" placeholder="Enter Book Name">

            <label>Author Name</label>
            <input type="text" name="author" placeholder="Enter Author Name">

            <label>Book Category</label>
            <select name="category">
                <option value="">-- Select Category --</option>
                <option>Computer Science</option>
                <option>Mathematics</option>
                <option>Networking</option>
                <option>Database</option>
                <option>Artificial Intelligence</option>
            </select>

            <label>Issue Date</label>
            <input type="date" name="issue_date">

            <label>Return Date</label>
            <input type="date" name="return_date">

            <div style="text-align:center">
                <button id="submitBtn" type="submit">Submit</button>
                <button type="reset">Clear</button>
            </div>

        </form>

        {{-- SUCCESS / ERROR MESSAGE --}}
        @if (session('success'))
            <script>
                alert("{{ session('success') }}");
            </script>
        @endif

        @if ($errors->any())
            <script>
                alert("{{ $errors->first() }}");
            </script>
        @endif

    </div>

</div>

@endsection
