<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CrystalLib</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            scroll-behavior: smooth;
            overflow-x: hidden;
            background: #d9f0ff;
        }

        /* NAVBAR SCROLL EFFECT */
        .navbar {
            transition: all 0.4s ease;
            padding: 1rem 0;
            background: #a3d5ff !important;
        }

        .navbar.scrolled {
            background: rgba(163, 213, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 51, 102, 0.1);
            padding: 0.5rem 0;
        }

        .navbar-brand, .nav-link {
            color: #003366 !important;
            font-weight: 600;
        }

        .navbar .btn-outline-light {
            border-color: #003366;
            color: #003366;
        }

        .navbar .btn-outline-light:hover {
            background: #003366;
            color: white;
        }

        /* HERO SECTION */
        .hero {
            height: 100vh;
            background: linear-gradient(135deg, #a3d5ff 0%, #83c9f4 100%);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 150%;
            height: 150%;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="white" opacity="0.2"/></svg>');
            animation: float 20s linear infinite;
        }

        @keyframes float {
            from { transform: translate(0, 0) rotate(0deg); }
            to { transform: translate(-50px, -50px) rotate(360deg); }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            animation: fadeInUp 1s ease;
            color: #003366;
        }

        .hero h1 .highlight {
            color: #369cdbff;
        }

        .hero p {
            animation: fadeInUp 1.2s ease;
            color: #003366;
        }

        .hero .btn {
            animation: fadeInUp 1.4s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* FLOATING BOOKS ANIMATION */
        .floating-book {
            position: absolute;
            font-size: 3rem;
            opacity: 0.15;
            animation: floatBook 15s ease-in-out infinite;
        }

        .floating-book:nth-child(1) { left: 10%; top: 20%; animation-delay: 0s; }
        .floating-book:nth-child(2) { right: 15%; top: 40%; animation-delay: 2s; }
        .floating-book:nth-child(3) { left: 20%; bottom: 30%; animation-delay: 4s; }
        .floating-book:nth-child(4) { right: 25%; bottom: 20%; animation-delay: 6s; }

        @keyframes floatBook {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(10deg); }
        }

        /* STATS SECTION */
        .stats {
            background: #83c9f4;
            color: #003366;
            position: relative;
            overflow: hidden;
        }

        .stats::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(0, 51, 102, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            from { transform: translate(0, 0); }
            to { transform: translate(50px, 50px); }
        }

        .stat-item {
            position: relative;
            z-index: 2;
            transition: transform 0.3s ease;
        }

        .stat-item:hover {
            transform: scale(1.1);
        }

        .stat-item h2 {
            font-size: 3.5rem;
            font-weight: 800;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.1);
            color: #003366;
        }

        .stat-item p {
            color: #003366;
        }

        /* FEATURE CARDS */
        .feature-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: none;
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            background: white;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(131, 201, 244, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .feature-card:hover::before {
            left: 100%;
        }

        .feature-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 51, 102, 0.2);
        }

        .feature-card i {
            transition: all 0.4s ease;
            display: inline-block;
            font-size: 3rem;
            color: #83c9f4;
        }

        .feature-card:hover i {
            transform: rotateY(360deg) scale(1.2);
        }

        .feature-card h5 {
            color: #003366;
        }

        .feature-card p {
            color: #555;
        }

        /* BOOK CARDS */
        .book-card {
            transition: all 0.4s ease;
            border-radius: 15px;
            overflow: hidden;
            cursor: pointer;
            position: relative;
            background: white;
        }

        .book-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(180deg, transparent 60%, rgba(0, 51, 102, 0.7));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .book-card:hover::after {
            opacity: 1;
        }

        .book-card img {
            height: 300px;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .book-card:hover img {
            transform: scale(1.1);
        }

        .book-card .card-body {
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
        }

        .book-card:hover .card-body {
            transform: translateY(-10px);
        }

        .book-card h6 {
            color: #003366;
        }

        /* PULSE BUTTON */
        .btn-main {
            background: #83c9f4;
            color: #003366;
            border: none;
            padding: 15px 40px;
            font-weight: 600;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .btn-main::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(0, 51, 102, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s ease, height 0.6s ease;
        }

        .btn-main:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-main:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(131, 201, 244, 0.5);
            background: #003366;
            color: white;
        }

        .btn-main span {
            position: relative;
            z-index: 1;
        }

        .btn-outline-glow {
            border: 2px solid #003366;
            color: #003366;
            background: transparent;
            padding: 15px 40px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-glow:hover {
            background: #003366;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 51, 102, 0.3);
        }

        /* SCROLL INDICATOR */
        .scroll-indicator {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            animation: bounce 2s infinite;
        }

        .scroll-indicator i {
            color: #003366;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
            40% { transform: translateX(-50%) translateY(-20px); }
            60% { transform: translateX(-50%) translateY(-10px); }
        }

        /* PARALLAX SECTIONS */
        .parallax-section {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s ease;
            background: #d9f0ff;
        }

        .parallax-section.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* SEARCH BAR IN HERO */
        .search-box {
            max-width: 600px;
            margin: 2rem auto;
            position: relative;
            animation: fadeInUp 1.6s ease;
        }

        .search-box input {
            border-radius: 50px;
            padding: 15px 60px 15px 25px;
            border: 2px solid #003366;
            font-size: 1.1rem;
            box-shadow: 0 10px 30px rgba(0, 51, 102, 0.2);
            background: white;
            color: #003366;
        }

        .search-box input::placeholder {
            color: #83c9f4;
        }

        .search-box button {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            background: #003366;
            border: none;
            color: white;
            transition: all 0.3s ease;
        }

        .search-box button:hover {
            background: #83c9f4;
            color: #003366;
        }

        /* LOADING ANIMATION */
        .loader {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(0, 51, 102, .3);
            border-radius: 50%;
            border-top-color: #003366;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* CATEGORY SECTION */
        .category-section {
            padding: 5rem 0;
            background: #d9f0ff;
        }

        .category-filter {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 3rem;
        }

        .category-btn {
            padding: 10px 25px;
            border: 2px solid #83c9f4;
            background: white;
            color: #003366;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .category-btn:hover, .category-btn.active {
            background: #83c9f4;
            color: white;
        }

        /* LIVE ACTIVITY */
        .live-activity {
            margin-top: 4rem;
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 51, 102, 0.1);
        }

        .live-activity h5 {
            color: #003366;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid #d9f0ff;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            background: #83c9f4;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .activity-item strong {
            color: #003366;
        }

        .activity-item em {
            color: #83c9f4;
        }

        /* 3D BOOK SHOWCASE */
        .book-showcase {
            padding: 5rem 0;
            background: linear-gradient(135deg, #a3d5ff 0%, #d9f0ff 100%);
        }

        .book-3d-container {
            perspective: 1000px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 400px;
        }

        .book-3d {
            width: 250px;
            height: 350px;
            position: relative;
            transform-style: preserve-3d;
            animation: rotate3d 10s infinite linear;
        }

        @keyframes rotate3d {
            from { transform: rotateY(0deg); }
            to { transform: rotateY(360deg); }
        }

        .book-cover {
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #003366 0%, #83c9f4 100%);
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            box-shadow: 0 20px 40px rgba(0, 51, 102, 0.3);
        }

        .book-cover i {
            font-size: 4rem;
            color: white;
            margin-bottom: 1rem;
        }

        .book-spine {
            position: absolute;
            width: 30px;
            height: 100%;
            background: #003366;
            right: -15px;
            transform: rotateY(90deg);
            border-radius: 0 10px 10px 0;
        }

        /* PROCESS TIMELINE */
        .process-timeline {
            padding: 5rem 0;
            background: #d9f0ff;
        }

        .timeline-container {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .timeline-line {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 4px;
            height: 100%;
            background: #83c9f4;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 4rem;
            display: flex;
            align-items: center;
        }

        .timeline-item:nth-child(odd) .timeline-content {
            margin-right: auto;
            text-align: right;
            padding-right: 3rem;
        }

        .timeline-item:nth-child(even) .timeline-content {
            margin-left: auto;
            text-align: left;
            padding-left: 3rem;
        }

        .timeline-content {
            width: 45%;
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 51, 102, 0.1);
        }

        .timeline-number {
            display: inline-block;
            width: 50px;
            height: 50px;
            background: #83c9f4;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .timeline-dot {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 20px;
            background: #003366;
            border-radius: 50%;
            border: 4px solid #d9f0ff;
        }

        .timeline-content h4 {
            color: #003366;
        }

        .timeline-content p {
            color: #555;
        }

        /* TESTIMONIALS */
        .testimonials-section {
            padding: 5rem 0;
            background: linear-gradient(135deg, #a3d5ff 0%, #83c9f4 100%);
        }

        .testimonial-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 51, 102, 0.2);
            transition: all 0.3s ease;
        }

        .testimonial-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 51, 102, 0.3);
        }

        .testimonial-avatar {
            width: 60px;
            height: 60px;
            background: #83c9f4;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.5rem;
            margin: 0 auto 1rem;
        }

        .rating-stars {
            text-align: center;
            margin-bottom: 1rem;
        }

        .rating-stars i {
            color: #FFD700;
        }

        .testimonial-card p {
            color: #555;
        }

        .testimonial-card h6 {
            color: #003366;
        }

        .testimonial-card small {
            color: #83c9f4;
        }

        /* FAQ SECTION */
        .faq-section {
            padding: 5rem 0;
            background: #d9f0ff;
        }

        .faq-item {
            background: white;
            border-radius: 10px;
            margin-bottom: 1rem;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 51, 102, 0.1);
        }

        .faq-question {
            padding: 1.5rem;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            transition: all 0.3s ease;
            color: #003366;
            font-weight: 600;
        }

        .faq-question:hover {
            background: #d9f0ff;
        }

        .faq-question i {
            transition: transform 0.3s ease;
            color: #83c9f4;
        }

        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background: #f8f9fa;
            padding: 0 1.5rem;
            color: #555;
        }

        .faq-item.active .faq-answer {
            max-height: 200px;
            padding: 1.5rem;
        }

        /* NEWSLETTER */
        .newsletter-section {
            padding: 5rem 0;
            background: linear-gradient(135deg, #83c9f4 0%, #a3d5ff 100%);
        }

        .newsletter-box {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 51, 102, 0.2);
        }

        .newsletter-box h3 {
            color: #003366;
        }

        .newsletter-box p {
            color: #555;
        }

        .newsletter-input {
            flex: 1;
            padding: 15px 25px;
            border: 2px solid #83c9f4;
            border-radius: 50px;
            font-size: 1.1rem;
        }

        /* FOOTER */
        footer {
            background: #003366;
            color: white;
        }

        footer h5, footer h6 {
            color: white;
        }

        footer p, footer a {
            color: #a3d5ff;
        }

        footer a:hover {
            color: #83c9f4;
        }

        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: #83c9f4;
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin-right: 0.5rem;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background: #a3d5ff;
            transform: translateY(-3px);
        }

        .footer-links a {
            color: #a3d5ff;
            text-decoration: none;
            margin: 0 1rem;
        }

        .footer-links a:hover {
            color: #83c9f4;
        }

        /* SCROLL TO TOP */
        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: #83c9f4;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .scroll-top.show {
            opacity: 1;
            visibility: visible;
        }

        .scroll-top:hover {
            background: #003366;
            transform: translateY(-5px);
        }

        .scroll-top i {
            color: white;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .hero h1 { font-size: 2rem; }
            .stat-item h2 { font-size: 2.5rem; }
            .timeline-content {
                width: 80%;
                margin: 0 auto;
                text-align: center !important;
                padding: 2rem !important;
            }
            .timeline-item:nth-child(odd) .timeline-content,
            .timeline-item:nth-child(even) .timeline-content {
                margin: 0 auto;
            }
        }

        /* TEXT COLORS */
        .text-primary-custom {
            color: #003366;
        }

        .text-secondary-custom {
            color: #83c9f4;
        }
    </style>
</head>
<body>

<div class="content-wrapper">

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            <i class="bi bi-book-fill"></i> CrystalLib
        </a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a href="#fitur" class="nav-link">Fitur</a></li>
                <li class="nav-item"><a href="#buku" class="nav-link">Buku</a></li>
                <li class="nav-item">
                    <a href="{{ route('buku.katalog') }}" class="nav-link">
                        Katalog 
                    </a>
                </li>
                    <li class="nav-item">
                    <a href="{{ route('riwayat') }}" class="nav-link">
                        riwayat 
                    </a>
                </li>
                <li class="nav-item"><a href="#kontak" class="nav-link">Kontak</a></li>
                {{-- Tombol Login / Logout dinamis --}}
    <li class="nav-item ms-2">
        @auth
            {{-- Kalau sudah login --}}
            <form action="{{ route('logout') }}" method="POST" class="d-inline mt-1">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right mt-1"></i> Logout
                </button>
            </form>

        @else
            {{-- Kalau belum login --}}
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
        @endauth
    </li>
            </ul>
        </div>
    </div>
</nav>

{{-- HERO --}}
<section class="hero d-flex align-items-center text-center">
    <div class="floating-book">📚</div>
    <div class="floating-book">📖</div>
    <div class="floating-book">📕</div>
    <div class="floating-book">📘</div>
    
    <div class="container hero-content">
        <h1 class="mb-3">Perpustakaan Digital <span class="highlight">Modern</span></h1>
        <p class="lead mb-4">
            Temukan, Pinjam, dan Baca Ribuan Koleksi Buku Favoritmu<br>
            Kapan Saja, Di Mana Saja
        </p>

        <div class="search-box">
            <input type="text" class="form-control" placeholder="Cari buku, penulis, atau kategori...">
            <button><i class="bi bi-search"></i></button>
        </div>

        <div class="d-flex justify-content-center flex-wrap gap-3 mt-4">
            <button class="btn btn-main btn-lg shadow" onclick="showNotification('Selamat datang! Mari mulai menjelajahi perpustakaan digital', 'success')">
                <span><i class="bi bi-rocket-takeoff"></i> Mulai Sekarang</span>
            </button>
            <button class="btn btn-outline-glow btn-lg" onclick="document.getElementById('fitur').scrollIntoView({behavior: 'smooth'})">
                <i class="bi bi-info-circle"></i> Pelajari Lebih Lanjut
            </button>
        </div>
    </div>

    <div class="scroll-indicator">
        <i class="bi bi-chevron-down fs-3"></i>
    </div>
</section>

{{-- STATS --}}
<section class="stats py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-4 stat-item">
                <h2 class="counter" data-target="10000">0</h2>
                <p class="fs-5">Koleksi Buku</p>
            </div>
            <div class="col-md-3 col-6 mb-4 stat-item">
                <h2 class="counter" data-target="5000">0</h2>
                <p class="fs-5">Anggota Aktif</p>
            </div>
            <div class="col-md-3 col-6 mb-4 stat-item">
                <h2 class="counter" data-target="50">0</h2>
                <p class="fs-5">Kategori</p>
            </div>
            <div class="col-md-3 col-6 mb-4 stat-item">
                <h2 class="counter" data-target="98">0</h2>
                <p class="fs-5">Kepuasan %</p>
            </div>
        </div>
    </div>
</section>

{{-- FITUR --}}
<section id="fitur" class="py-5 parallax-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary-custom mb-3">Fitur Unggulan</h2>
            <p class="lead" style="color: #555;">Nikmati pengalaman perpustakaan digital yang modern dan mudah</p>
        </div>
        <div class="row g-4">

            <div class="col-md-4">
                <div class="card feature-card h-100 text-center p-4 shadow">
                    <i class="bi bi-search mb-3"></i>
                    <h5 class="fw-bold">Pencarian Cerdas</h5>
                    <p>Temukan buku yang kamu cari dengan mudah menggunakan fitur pencarian canggih</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card h-100 text-center p-4 shadow">
                    <i class="bi bi-phone mb-3"></i>
                    <h5 class="fw-bold">Akses Mobile</h5>
                    <p>Akses perpustakaan dari smartphone atau tablet kapan saja dan dimana saja</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card h-100 text-center p-4 shadow">
                    <i class="bi bi-bookmark-heart mb-3"></i>
                    <h5 class="fw-bold">Favorit & Wishlist</h5>
                    <p>Simpan buku favorit dan buat daftar bacaan yang ingin kamu pinjam</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card h-100 text-center p-4 shadow">
                    <i class="bi bi-bell mb-3"></i>
                    <h5 class="fw-bold">Notifikasi Real-time</h5>
                    <p>Dapatkan notifikasi tentang batas pengembalian dan ketersediaan buku</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card h-100 text-center p-4 shadow">
                    <i class="bi bi-graph-up mb-3"></i>
                    <h5 class="fw-bold">Statistik Membaca</h5>
                    <p>Pantau progress dan statistik membacamu dengan dashboard interaktif</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card h-100 text-center p-4 shadow">
                    <i class="bi bi-shield-check mb-3"></i>
                    <h5 class="fw-bold">Aman & Terpercaya</h5>
                    <p>Data kamu aman dengan sistem keamanan tingkat tinggi</p>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- BUKU POPULER --}}
<section id="buku" class="category-section parallax-section">
     <div class="row g-4" id="bookGrid">
     <h2 class="text-center mb-3 fw-bold text-primary-custom">Buku Populer</h2>
        <p class="text-center mb-5" style="color: #555;">Jelajahi koleksi terbaik dari berbagai kategori</p>

          {{-- Category Filter --}}
        <div class="category-filter">
            <button class="category-btn active" data-category="all">Semua</button>
            @foreach($kategoris as $kategori)
                <button class="category-btn" data-category="{{ $kategori->id }}">{{ $kategori->nama }}</button>
            @endforeach
        </div>
            @foreach($bukus as $buku)
            <div class="col-md-3 book-item" data-category="{{ $buku->kategori_id }}">
                <div class="card book-card shadow">
                    @if($buku->image)
                        <img src="{{ asset('storage/' . $buku->image) }}" class="card-img-top" alt="{{ $buku->judul }}">
                    @else
                        {{-- Placeholder jika tidak ada gambar --}}
                        <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 300px;">
                            <div class="text-center">
                                <i class="bi bi-book" style="font-size: 4rem; color: #83c9f4;"></i>
                                <p class="mt-2 text-muted small">Tidak ada gambar</p>
                            </div>
                        </div>
                    @endif
                    
                    <div class="card-body text-center">
                        <h6 class="fw-bold">{{ Str::limit($buku->judul, 30) }}</h6>
                        <small class="text-muted">{{ Str::limit($buku->penulis, 25) }}</small>
                        
                        {{-- Rating (bisa dimodifikasi sesuai kebutuhan) --}}
                        <div class="mt-2">
                            @php
                                // Generate random rating untuk demo, atau bisa dari database
                                $rating = rand(3, 5);
                                $hasHalf = rand(0, 1);
                            @endphp
                            
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $rating)
                                    <i class="bi bi-star-fill text-warning"></i>
                                @elseif($i == $rating + 1 && $hasHalf)
                                    <i class="bi bi-star-half text-warning"></i>
                                @else
                                    <i class="bi bi-star text-warning"></i>
                                @endif
                            @endfor
                        </div>
                        
                        
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        {{-- Live Activity Feed --}}
        <div class="live-activity mt-5">
            <h5 class="mb-3"><i class="bi bi-activity"></i> Aktivitas Terbaru</h5>
            <div id="activityFeed">
                @if(isset($recentActivities) && $recentActivities->count() > 0)
                    @foreach($recentActivities as $activity)
                    <div class="activity-item">
                        <div class="activity-icon"><i class="bi bi-book"></i></div>
                        <div>
                            <strong>{{ $activity->user->name ?? 'User' }}</strong> meminjam <em>{{ $activity->buku->judul ?? 'Buku' }}</em>
                            <small class="d-block text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="activity-item">
                        <div class="activity-icon"><i class="bi bi-book"></i></div>
                        <div>
                            <strong>Belum ada aktivitas</strong>
                            <small class="d-block text-muted">Jadilah yang pertama meminjam buku!</small>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>



{{-- PROCESS TIMELINE --}}
<section class="process-timeline" id="cara-kerja">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary-custom mb-3">Cara Meminjam Buku</h2>
            <p class="lead" style="color: #555;">Proses mudah dalam 4 langkah sederhana</p>
        </div>

        <div class="timeline-container">
            <div class="timeline-line"></div>

            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-number">1</div>
                    <h4 class="fw-bold mb-3">Daftar & Login</h4>
                    <p>Buat akun gratis dan verifikasi email Anda untuk mulai menjelajahi ribuan koleksi buku</p>
                </div>
                <div class="timeline-dot"></div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-number">2</div>
                    <h4 class="fw-bold mb-3">Cari Buku</h4>
                    <p>Gunakan fitur pencarian cerdas untuk menemukan buku berdasarkan judul, penulis, atau kategori</p>
                </div>
                <div class="timeline-dot"></div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-number">3</div>
                    <h4 class="fw-bold mb-3">Pinjam Buku</h4>
                    <p>Klik tombol pinjam dan beritahu admin jika kamu ingin pinjam</p>
                </div>
                <div class="timeline-dot"></div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-number">4</div>
                    <h4 class="fw-bold mb-3">Kembalikan Otomatis</h4>
                    <p>Sistem akan mengembalikan buku secara otomatis setelah masa peminjaman berakhir</p>
                </div>
                <div class="timeline-dot"></div>
            </div>
        </div>
    </div>
</section>

{{-- TESTIMONIALS --}}
<section class="testimonials-section" id="testimoni">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary-custom mb-3">Kata Mereka</h2>
            <p class="lead" style="color: #555;">Pengalaman pengguna dari berbagai kalangan</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-avatar">AS</div>
                    <div class="rating-stars">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="fst-italic">"Perpustakaan digital terbaik! Koleksinya lengkap dan interfacenya sangat user-friendly. Sangat membantu untuk riset kuliah saya."</p>
                    <h6 class="fw-bold mb-1">Ahmad Syarif</h6>
                    <small>Mahasiswa</small>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-avatar">DP</div>
                    <div class="rating-stars">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-half"></i>
                    </div>
                    <p class="fst-italic">"Sangat membantu dalam mengelola peminjaman buku perpustakaan sekolah. Sistemnya mudah dipahami dan efisien."</p>
                    <h6 class="fw-bold mb-1">Dina Pratiwi</h6>
                    <small>Guru</small>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-avatar">RH</div>
                    <div class="rating-stars">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="fst-italic">"Sistem peminjaman yang cepat dan mudah. Anak saya jadi lebih suka membaca sejak menggunakan aplikasi ini."</p>
                    <h6 class="fw-bold mb-1">Rina Handayani</h6>
                    <small>Orang Tua</small>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FAQ SECTION --}}
<section class="faq-section" id="faq">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary-custom mb-3">Pertanyaan Umum</h2>
            <p class="lead" style="color: #555;">Jawaban untuk pertanyaan yang sering diajukan</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Bagaimana cara mendaftar sebagai anggota?</span>
                        <i class="bi bi-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Klik tombol "Daftar" di halaman utama, isi formulir pendaftaran dengan data lengkap, verifikasi email Anda, dan akun Anda siap digunakan.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Berapa lama masa peminjaman buku?</span>
                        <i class="bi bi-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Masa peminjaman standar adalah 7 hari. Jika lewat maka akan dikenakan denda seharinya 1000.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Apakah ada biaya untuk menggunakan layanan ini?</span>
                        <i class="bi bi-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Pendaftaran dan akses dasar ke perpustakaan digital kami sepenuhnya gratis.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Bagaimana jika saya terlambat mengembalikan buku?</span>
                        <i class="bi bi-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Sistem akan otomatis menghitung denda dan akan ada denda sebesar Rp 1.000 per hari keterlambatan.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- NEWSLETTER --}}
<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-box">
            <div class="text-center mb-4">
                <i class="bi bi-envelope-heart" style="font-size: 4rem; color: #83c9f4;"></i>
                <h3 class="mt-3 mb-3">Dapatkan Update Terbaru</h3>
                <p>Subscribe newsletter kami untuk info buku baru, promo, dan event menarik</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="input-group">
                        <input type="email" class="newsletter-input" id="newsletterEmail" placeholder="Masukkan email Anda">
                        <button class="btn btn-main ms-2" onclick="subscribeNewsletter()">
                            <i class="bi bi-send"></i> Subscribe
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-5 text-center parallax-section">
    <div class="container">
        <h2 class="fw-bold mb-3 text-primary-custom">Siap Memulai Petualangan Membaca?</h2>
        <p class="mb-4 lead" style="color: #555;">Bergabunglah dengan ribuan pembaca lainnya dan akses koleksi buku terbaik</p>
        @if(Auth::check())
            <a href="{{ route('buku.katalog') }}" class="btn btn-main btn-lg">
                <i class="bi bi-speedometer2"></i> Lihat Buku
            </a>
        @else
            <a href="{{ route('register') }}" class="btn btn-main btn-lg">
                <i class="bi bi-person-plus"></i> Daftar Sekarang Gratis
            </a>
        @endif

    </div>
</section>

{{-- FOOTER --}}
<footer id="kontak" class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-book-fill"></i>  CrystalLib</h5>
                <p>Sistem perpustakaan digital modern untuk kemudahan akses ke ribuan koleksi buku</p>
                
            </div>
            <div class="col-md-4 mb-4">
                <h6 class="fw-bold mb-3">Link Cepat</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#fitur" class="text-decoration-none">Fitur</a></li>
                    <li class="mb-2"><a href="#buku" class="text-decoration-none">Buku Populer</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none">Tentang Kami</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none">Kontak</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h6 class="fw-bold mb-3">Hubungi Kami</h6>
                <p class="mb-2"><i class="bi bi-geo-alt me-2"></i>Kendal, Indonesia</p>
                <p class="mb-2"><i class="bi bi-envelope me-2"></i>info@CrystalLib.com</p>
                <p><i class="bi bi-telephone me-2"></i>+62 123 456 7890</p>
            </div>
        </div>
        <hr style="color: #a3d5ff;">
        <div class="row">
            <div class="col-12 text-center">
                <span class="text-secondary">
        <i class="bi bi-c-circle"></i>
        {{ date('Y') }} <strong>CrystalLib</strong> By Gilang
    </span>
            </div>
        </div>
    </div>
</footer>

</div>

{{-- Scroll to Top Button --}}
<div class="scroll-top" id="scrollTop">
    <i class="bi bi-arrow-up fs-4"></i>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

<script>
    // NAVBAR SCROLL EFFECT
    window.addEventListener('scroll', () => {
        const nav = document.getElementById('mainNav');
        const scrollTop = document.getElementById('scrollTop');
        
        if (window.scrollY > 50) {
            nav.classList.add('scrolled');
            scrollTop.classList.add('show');
        } else {
            nav.classList.remove('scrolled');
            scrollTop.classList.remove('show');
        }
    });

    // SCROLL TO TOP
    document.getElementById('scrollTop').addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // COUNTER ANIMATION
    const counters = document.querySelectorAll('.counter');
    let animated = false;

    const animateCounters = () => {
        counters.forEach(counter => {
            const target = +counter.dataset.target;
            let count = 0;
            const duration = 2000;
            const increment = target / (duration / 16);

            const update = () => {
                count += increment;
                if (count < target) {
                    counter.innerText = Math.ceil(count).toLocaleString();
                    requestAnimationFrame(update);
                } else {
                    counter.innerText = target.toLocaleString() + (target === 98 ? '%' : '+');
                }
            };
            update();
        });
    };

    // SCROLL ANIMATION
    const observerOptions = {
        threshold: 0.2,
        rootMargin: '0px 0px -100px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                
                // Trigger counter animation when stats section is visible
                if (entry.target.classList.contains('stats') && !animated) {
                    animateCounters();
                    animated = true;
                }
            }
        });
    }, observerOptions);

    // Observe all parallax sections
    document.querySelectorAll('.parallax-section').forEach(section => {
        observer.observe(section);
    });

    // Also observe stats section for counter
    observer.observe(document.querySelector('.stats'));

    // SMOOTH SCROLL
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // SEARCH BOX INTERACTION
    const searchInput = document.querySelector('.search-box input');
    const searchBtn = document.querySelector('.search-box button');

    searchInput.addEventListener('focus', function() {
        this.parentElement.style.transform = 'scale(1.05)';
    });

    searchInput.addEventListener('blur', function() {
        this.parentElement.style.transform = 'scale(1)';
    });

    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && this.value.trim()) {
            performSearch(this.value);
        }
    });

    searchBtn.addEventListener('click', function() {
        if (searchInput.value.trim()) {
            performSearch(searchInput.value);
        }
    });

    function performSearch(query) {
        showNotification(`Mencari: "${query}"...`, 'info');
        searchInput.value = '';
        
        // Smooth scroll to book section
        setTimeout(() => {
            document.getElementById('buku').scrollIntoView({ behavior: 'smooth' });
        }, 500);
    }

    // BOOK CARD CLICK
    document.querySelectorAll('.book-card').forEach(card => {
        card.addEventListener('click', function(e) {
            if (!e.target.closest('button')) {
                const title = this.querySelector('h6').textContent;
                showNotification(`Membuka detail: ${title}`, 'info');
            }
        });
    });

    // BORROW BOOK BUTTON
    document.querySelectorAll('.borrow-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const card = this.closest('.book-card');
            const title = card.querySelector('h6').textContent;
            const author = card.querySelector('small').textContent;
            
            // Change button state
            this.innerHTML = '<i class="bi bi-check-circle"></i> Dipinjam';
            this.style.background = '#28a745';
            this.disabled = true;
            
            showNotification(`Berhasil meminjam "${title}" oleh ${author}`, 'success');
            
            // Add to activity feed
            addActivity('Anda', title);
        });
    });

    // NOTIFICATION SYSTEM
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 100px;
            right: 20px;
            background: ${type === 'success' ? '#28a745' : type === 'info' ? '#83c9f4' : '#ffc107'};
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            z-index: 10000;
            animation: slideIn 0.3s ease;
            max-width: 350px;
        `;
        notification.innerHTML = `
            <i class="bi bi-${type === 'success' ? 'check-circle' : 'info-circle'} me-2"></i>
            ${message}
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // Add animation styles
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from { transform: translateX(400px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(400px); opacity: 0; }
        }
    `;
    document.head.appendChild(style);

    // CATEGORY FILTER
    const categoryBtns = document.querySelectorAll('.category-btn');
    const bookItems = document.querySelectorAll('.book-item');

    categoryBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            categoryBtns.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');

            const category = this.dataset.category;
            let visibleCount = 0;

            bookItems.forEach((item, index) => {
                if (category === 'all' || item.dataset.category === category) {
                    setTimeout(() => {
                        item.style.display = 'block';
                        item.style.animation = 'fadeInUp 0.5s ease forwards';
                    }, index * 50);
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            showNotification(`Menampilkan ${visibleCount} buku kategori ${category === 'all' ? 'semua' : category}`, 'info');
        });
    });

    // Add fade in animation for books
    const bookStyle = document.createElement('style');
    bookStyle.textContent = `
        @keyframes fadeInUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    `;
    document.head.appendChild(bookStyle);

    // FAQ ACCORDION
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        question.addEventListener('click', () => {
            // Close other items
            faqItems.forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('active');
                }
            });
            // Toggle current item
            item.classList.toggle('active');
        });
    });

    // SIMULATE LIVE ACTIVITY
    const activities = [
        { name: 'Budi', book: 'Laskar Pelangi', time: '2 menit yang lalu' },
        { name: 'Siti', book: 'Bumi Manusia', time: '5 menit yang lalu' },
        { name: 'Ahmad', book: 'Negeri 5 Menara', time: '8 menit yang lalu' },
        { name: 'Rina', book: 'Perahu Kertas', time: '12 menit yang lalu' }
    ];

    let activityIndex = 0;
    const activityFeed = document.getElementById('activityFeed');

    function updateActivityFeed() {
        activityIndex = (activityIndex + 1) % activities.length;
        const activity = activities[activityIndex];
        
        activityFeed.innerHTML = `
            <div class="activity-item" style="animation: fadeInLeft 0.5s ease;">
                <div class="activity-icon"><i class="bi bi-book"></i></div>
                <div>
                    <strong>${activity.name}</strong> meminjam <em>${activity.book}</em>
                    <small class="d-block text-muted">${activity.time}</small>
                </div>
            </div>
        `;
    }

    setInterval(updateActivityFeed, 5000);

    // Add activity animation
    const activityStyle = document.createElement('style');
    activityStyle.textContent = `
        @keyframes fadeInLeft {
            from { transform: translateX(-30px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    `;
    document.head.appendChild(activityStyle);

    function addActivity(name, book) {
        activities.unshift({ name, book, time: 'Baru saja' });
        if (activities.length > 10) activities.pop();
        updateActivityFeed();
    }

    // NEWSLETTER SUBSCRIPTION
    function subscribeNewsletter() {
        const email = document.getElementById('newsletterEmail');
        if (email.value.trim() && email.value.includes('@')) {
            showNotification(`Terima kasih! Email ${email.value} berhasil didaftarkan`, 'success');
            email.value = '';
        } else {
            showNotification('Mohon masukkan email yang valid', 'warning');
        }
    }

    // FEATURE CARD CLICK INFO
    document.querySelectorAll('.feature-card').forEach(card => {
        card.addEventListener('click', function() {
            const title = this.querySelector('h5').textContent;
            showNotification(`Fitur: ${title}`, 'info');
        });
    });

   
</script>

</body>
</html>
                