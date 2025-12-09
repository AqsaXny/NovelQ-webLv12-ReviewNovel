<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>NovelQ</title>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous">

  <style>

    :root {
      --coffee-dark: #4B2E1E;
      --coffee-medium: #6B4226;
      --coffee-light: #8B5A2B;
      --coffee-bg: #F5EDE4;
      --coffee-text: #3B2C24;
    }

    body {
      background-color: var(--coffee-bg);
      color: var(--coffee-text);
      font-family: "Poppins", sans-serif;
    }

    /* Navbar*/
    .navbar {
      background-color: var(--coffee-dark) !important;
    }
    .navbar-brand {
      font-weight: 700;
      color: #fff !important;
      letter-spacing: 0.5px;
    }
    .navbar-nav .nav-link {
      color: #f5f5f5 !important;
      font-weight: 500;
      transition: 0.3s;
    }
    .navbar-nav .nav-link:hover {
      color: var(--coffee-light) !important;
    }

    .btn-coffee {
      background-color: var(--coffee-medium);
      color: #fff;
      border: none;
      transition: 0.3s;
    }
    .btn-coffee:hover {
      background-color: var(--coffee-light);
      color: #fff;
    }

    .book-card img {
      object-fit: contain;
      width: 100%;
      height: 220px;
      padding: 5px;
      border-radius: .5rem;
    }
    
    .btn-outline-coffee {
      color: var(--coffee-medium);
      border: 1px solid var(--coffee-medium);
    }
    .btn-outline-coffee:hover {
      background-color: var(--coffee-medium);
      color: #fff;
    }

    /* Content Container */
    main {
      padding: 40px 0;
    }
    .content-box {
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      padding: 30px;
    }

    footer {
      background-color: var(--coffee-dark);
      color: #e5e5e5;
      padding: 20px 0;
    }
    footer small {
      color: #c7bfb8;
    }
  </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">NovelQ</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsMain" aria-controls="navbarsMain" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarsMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
        <li class="nav-item"><a class="nav-link disabled" href="#">Genre</a></li>
        <li class="nav-item"><a class="nav-link disabled"href="#">Review Saya</a></li>
        </li>
        <li class="nav-item"><a class="nav-link disabled" href="#">Forum</a></li>
      </ul>

      {{-- Forum untuk diskusi antar novel kyk thread soon --}}

      <form class="d-flex me-3" action="{{ route('search') }}" method="GET" role="search">
        <input class="form-control me-2" type="search" placeholder="Cari novel..." name="query" aria-label="Search" value="{{ request('query') }}">
        <button class="btn btn-coffee" type="submit">Cari</button>
      </form>
      <a href="#" class="btn btn-coffee">Masuk</a>
    </div>
  </div>
</nav>

<!-- Main Content -->
<main>
  <div class="container">
    <div class="content-box">
      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      @yield('content')
    </div>
  </div>
</main>

<footer class="text-center">
  <div class="container">
    <small>&copy; {{ date('Y') }} copyrgiht by NovelQ </small>
  </div>
</footer>

<script
  src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
  crossorigin="anonymous">
</script>
</body>
</html>
