<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Perpustakaan Futuristik</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #0f0c29;
      background: linear-gradient(to right, #24243e, #302b63, #0f0c29);
      color: #fff;
      min-height: 100vh;
    }
    .navbar {
      background: rgba(0,0,0,0.3) !important;
      backdrop-filter: blur(10px);
    }
    .hero {
      margin-top: 120px;
    }
    .btn-glow {
      background: #0ff;
      border: none;
      color: #000;
      font-weight: bold;
      box-shadow: 0 0 10px #0ff;
    }
    .btn-glow:hover {
      background: #0cc;
      box-shadow: 0 0 20px #0cc;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="#">FutureLib</a>
    <div class="ms-auto">
      @auth
        <a href="{{ route('logout') }}" class="btn btn-sm btn-outline-light"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
      @else
        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">Login</a>
      @endauth
    </div>
  </div>
</nav>

<div class="container text-center hero">
  <h1 class="mb-3">Selamat Datang di FutureLib</h1>
  <p class="mb-4">Temukan buku favoritmu di perpustakaan masa depan.</p>
  @auth
    <a href="/dashboard" class="btn btn-glow">Masuk ke Dashboard</a>
  @else
    <a href="{{ route('login') }}" class="btn btn-glow">Login untuk Meminjam Buku</a>
  @endauth
</div>

</body>
</html>