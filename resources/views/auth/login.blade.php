<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-60: #d9f0ff;
      --secondary-30: #a3d5ff;
      --accent-10: #83c9f4;
      --text-primary: #1e3a5f;
      --text-secondary: #4a6fa5;
      --success: #22C55E;
      --danger: #EF4444;
      --warning: #F97316;
      --border: #b8dff5;
    }
    body {
      background: var(--primary-60);
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }
    .glass-card {
      background: rgba(255, 255, 255, .7);
      backdrop-filter: blur(5px);
      border-radius: 15px;
      border: 1px solid rgba(255, 255, 255, .4);
    }
    .form-label { font-weight: 600; color: var(--text-primary); }
    .form-control {
      border: 2px solid var(--border);
      border-radius: 12px;
      background: var(--primary-60);
      transition: all .3s;
    }
    .form-control:focus {
      background: white;
      border-color: var(--accent-10);
      box-shadow: 0 0 0 4px rgba(131, 201, 244, .1);
    }
    .btn-primary {
      background: var(--accent-10);
      border: none;
      border-radius: 12px;
      transition: all .3s;
    }
    .btn-primary:hover {
      background: var(--secondary-30);
      transform: translateY(-2px);
    }
  </style>
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

<div class="card shadow p-4 glass-card" style="width: 100%; max-width: 400px;">
  <h4 class="text-center mb-3">Login</h4>

  @if($errors->any())
      <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="mb-3">
      <label for="login" class="form-label">Email atau Username</label>
      <input type="text" name="login" id="login" class="form-control" required autofocus>
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" name="password" id="password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Masuk</button>
  </form>

  <div class="text-center mt-3">
    <small>Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></small>
  </div>
</div>

</body>
</html>