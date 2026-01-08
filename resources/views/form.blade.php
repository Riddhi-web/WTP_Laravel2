@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Contact Us</h3>

    <form>
        <input type="text" class="form-control mb-2" placeholder="Enter your name">
        <input type="email" class="form-control mb-2" placeholder="Enter your email">
        <textarea class="form-control mb-2" placeholder="Your message"></textarea>
        <button class="btn btn-warning">Send Message</button>
    </form>
</div>
@endsection
