<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard' }}</title>

    <!-- Bootstrap CSS -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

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
        
        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: var(--accent-10);
            padding-top: 20px;
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        
        .sidebar.collapsed {
            transform: translateX(-100%);
        }
        
        .sidebar a {
            color: #fff;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
        }
        
        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .content {
            margin-left: 240px;
            padding: 25px;
            transition: margin-left 0.3s ease;
        }
        
        .navbar-custom {
            margin-left: 240px;
            transition: margin-left 0.3s ease;
            background: rgba(255, 255, 255, .7);
            backdrop-filter: blur(5px);
            border-bottom: 1px solid rgba(255, 255, 255, .4);
        }
        
        /* Responsivitas: Pada layar kecil, sembunyikan sidebar dan adjust margin */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .content, .navbar-custom {
                margin-left: 0;
            }
            .navbar-custom {
                position: relative;
            }
        }
        
        /* Hamburger button styling */
        .hamburger {
            display: none;
            background: none;
            border: none;
            color: var(--accent-10);
            font-size: 24px;
            cursor: pointer;
        }
        
        @media (max-width: 768px) {
            .hamburger {
                display: block;
            }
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
        .table-glass {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(163, 213, 255, .3);
        }
        .table-glass thead {
            background: var(--secondary-30);
            color: white;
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
        .btn-success {
            background: var(--success);
            border: none;
            border-radius: 12px;
            transition: all .3s;
        }
        .btn-success:hover {
            background: #16a34a;
            transform: translateY(-2px);
        }
        .btn-danger {
            background: var(--danger);
            border: none;
            border-radius: 12px;
        }
        .badge {
            border-radius: 12px;
            padding: 0.5em 0.75em;
        }
        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: var(--accent-10);
            padding: 20px 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }
.user-box {
    text-align: center;
    padding: 10px 15px 20px;
    border-bottom: 1px solid rgba(255,255,255,.3);
}

.user-avatar {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: white;
    color: var(--accent-10);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    margin: 0 auto 10px;
}

.user-name {
    color: white;
    font-weight: 600;
}

.user-role {
    font-size: 12px;
    background: rgba(255,255,255,.25);
    color: white;
    padding: 4px 10px;
    border-radius: 20px;
    display: inline-block;
    margin-top: 5px;
}

    </style>
</head>
<body>

   <div class="sidebar" id="sidebar">

    {{-- USER INFO --}}
    <div class="user-box">
        <div class="user-avatar">
            <i class="bi bi-person"></i>
        </div>
        <div class="user-name">
            {{ Auth::user()->name }}
        </div>
        <div class="user-role">
            {{ ucfirst(Auth::user()->role) }}
        </div>
    </div>

    {{-- MENU --}}
        <div class="flex-grow-1 mt-3">
            <a href="/dashboard"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>

            @if(Auth::user()->role === 'superadmin')
                <a href="/buku"><i class="bi bi-book me-2"></i> Manage Buku</a>
                <a href="/user"><i class="bi bi-people me-2"></i> Kelola User</a>
            @endif

            @if(in_array(Auth::user()->role, ['admin','superadmin']))
                <a href="/pinjam"><i class="bi bi-journal-arrow-up me-2"></i> Kelola Pinjam</a>
                <a href="/pengembalian"><i class="bi bi-arrow-return-left me-2"></i> Kelola Kembali</a>
            @endif

            @if(Auth::user()->role === 'anggota')
                <a href="/riwayat"><i class="bi bi-clock-history me-2"></i> Riwayat Peminjaman</a>
            @endif
        </div>

    {{-- LOGOUT --}}
    <div class="px-3 pb-3">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-light w-100">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>

</div>


    <!-- CONTENT -->
    <main class="content">
        @yield('content')
    </main>

    <!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, easing: 'ease-in-out', once: true });
    </script>
    
    <!-- Custom JS untuk toggle sidebar -->
    <script>
        document.getElementById('hamburgerBtn').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        });
    </script>



</body>
</html>