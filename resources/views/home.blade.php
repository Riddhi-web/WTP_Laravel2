@extends('layouts.app')

@section('content')
<main class="main-content">

  <section class="center-section">
    <h3>About Our Institute</h3>
    <p>
      At Government MCA College, Maninagar, we provide high-quality education in the field of Computer Applications.
      Our experienced faculties and Principal Dr. Chetan B. Bhatt are dedicated to imparting practical and theoretical
      knowledge.
    </p>

    <h3>Our Mission</h3>
    <p>
      We aim to produce skilled professionals who excel in their respective fields. With state-of-the-art
      infrastructure and innovative teaching methods, we strive for academic excellence.
    </p>

    <h4>Contact Us</h4>
    <form>
      <label>Name:</label>
      <input type="text">

      <label>Email:</label>
      <input type="email">

      <label>Message:</label>
      <textarea rows="4"></textarea>

      <input type="submit" value="Send Message">
    </form>
  </section>

  <section class="left-section">
    <h3>Latest News</h3>
    <ol>
      <li>New Admissions 2025</li>
      <li>Annual Cultural Event: 30 Sept – 5 Oct 2025</li>
      <li>Seminar on AI – 15 Oct</li>
    </ol>
  </section>

</main>
@endsection
