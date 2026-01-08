@extends('layouts.app')

{{-- Page-specific CSS --}}
<link rel="stylesheet" href="{{ asset('css/about.css') }}">

@section('content')

<!-- About Section -->
<section class="about-overlap">

  <div class="about-wrapper">

    <!-- IMAGE (OVERLAPPED) -->
    <div class="about-image">
      <img src="{{ asset('image/about_img.png') }}" alt="About Image">
    </div>

    <!-- CONTENT -->
    <div class="about-text">
      <h1>ABOUT US</h1>

      <p>
        Government MCA College, Maninagar is committed to providing quality education
        in the field of Computer Applications. The institution focuses on building
        strong technical foundations along with practical exposure.
      </p>

      <p>
        Our aim is to nurture skilled professionals who can adapt to modern industry
        requirements and contribute effectively to society through innovation,
        discipline, and continuous learning.
      </p>
    </div>

  </div>

</section>

@endsection
