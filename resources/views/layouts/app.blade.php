<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>GMCA Website</title>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

<header class="header">
  <div class="header-images">

    @foreach ($people as $p)

      @php
        $isLoggedIn = auth()->check();
        $isCurrentUser = $isLoggedIn && auth()->user()->email === $p['email'];
        $disableImage = $isLoggedIn && !$isCurrentUser;
      @endphp

      <form method="POST"
            action="{{ route('image.login') }}"
            style="display:inline;">
        @csrf

        <input type="hidden" name="email" value="{{ $p['email'] }}">

        <button type="submit"
                style="border:none; background:none; padding:0;"
                {{ $disableImage ? 'disabled' : '' }}>

          <div class="img-box {{ $disableImage ? 'disabled' : '' }}">
            <img src="{{ asset('image/'.$p['file']) }}" alt="{{ $p['name'] }}">
            <p>{{ $p['code'] }}</p>
          </div>

        </button>
      </form>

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

<nav class="navbar">
  <a href="/">Home</a>
  <a href="/library-form">Library Form</a>

  @auth
    <a href="/my-books">My Issued Books</a>
  @endauth

  <a href="/calculator">Calculator</a>
  <a href="/about">About</a>

  @auth
    <a href="#"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        Logout
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
      @csrf
    </form>
  @else
    <a href="{{ route('login') }}">Login</a>
    <a href="{{ route('register') }}">Register</a>
  @endauth
</nav>

@yield('content')

<footer class="footer">
  &copy; 2024 Government MCA College, Maninagar — All Rights Reserved.
</footer>

</body>
</html>
