<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun Baru</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AOS CSS untuk animasi -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">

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

        /* Tema Glass Card Global */
        .glass-card {
            background: rgba(255, 255, 255, .7);
            backdrop-filter: blur(5px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, .4);
        }
        .form-label { font-weight: 600; color: var(--text-primary); }
        .form-control, .form-select {
            border: 2px solid var(--border);
            border-radius: 12px;
            background: var(--primary-60);
            transition: all .3s;
        }
        .form-control:focus, .form-select:focus {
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
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="glass-card p-4" data-aos="fade-up">
                    <h2 class="text-center mb-4" style="color: var(--text-primary);">Daftar Akun Baru</h2>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="form-control">
                            @error('name')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" value="{{ old('username') }}" required class="form-control">
                            @error('username')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="form-control">
                            @error('email')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" required class="form-control">
                            @error('password')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" required class="form-control">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Daftar</button>
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('login') }}" class="btn btn-link">Sudah punya akun? Masuk</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, easing: 'ease-in-out', once: true });
    </script>
</body>
</html>