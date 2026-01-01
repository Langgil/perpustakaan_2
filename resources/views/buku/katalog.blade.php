<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Buku</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    {{-- AOS Animation CSS --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
</head>
<body>

    <!-- NAVBAR SESUAI HOME -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNav" style="background: rgba(163, 213, 255, 0.95) !important; backdrop-filter: blur(10px);">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary-custom" href="{{ url('/') }}">
      <i class="bi bi-book-fill"></i> CrystalLib
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a href="{{ url('/') }}" class="nav-link text-primary-custom">home</a></li>
        <li class="nav-item">
          <a href="{{ route('buku.katalog') }}" class="nav-link text-primary-custom active">Katalog</a>
        </li>
        </li>
            <li class="nav-item">
             <a href="{{ route('riwayat') }}" class="nav-link">
                riwayat 
                </a>
            </li>
        {{-- Tombol Login / Logout dinamis --}}
            <li class="nav-item ms-2">
                @auth
                    {{-- Kalau sudah login --}}
                    <form action="{{ route('logout') }}" method="POST" class="d-inlin mt-1">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-box-arrow-right"></i> Logout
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
<!-- Main Container -->
<div class="catalog-container mt-5">
    <div class="container">
        
        <!-- Page Header -->
        <div class="page-header" data-aos="fade-down">
            <h1>
                <i class="bi bi-bookshelf"></i>
                Katalog Buku
            </h1>
            <p>Temukan buku favoritmu di koleksi kami</p>
        </div>

        <!-- Search Section -->
        <div class="search-section" data-aos="fade-up">
            <form action="{{ route('buku.katalog') }}" method="GET">
                <div class="row g-3">
                    
                    <!-- Search Input -->
                    <div class="col-lg-5">
                        <div class="search-input-group">
                            <i class="bi bi-search search-icon"></i>
                            <input type="text" name="search" class="search-input" 
                                   placeholder="Cari judul, penulis, penerbit..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>

                    <!-- Category Select -->
                    <div class="col-lg-4">
                        <div class="category-select-wrapper">
                            <i class="bi bi-tag category-icon"></i>
                            <select name="kategori_id" class="category-select">
                                <option value="">Semua Kategori</option>
                                @foreach($kategori as $k)
                                    <option value="{{ $k->id }}" {{ request('kategori_id') == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="col-lg-3">
                        <div class="search-actions">
                            <button type="submit" class="btn-search">
                                <i class="bi bi-search"></i>
                                Cari
                            </button>
                            @if(request('search') || request('kategori_id'))
                            <button type="button" onclick="window.location='{{ route('buku.katalog') }}'" class="btn-reset">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Result Info Bar -->
        <div class="result-info" data-aos="fade-up">
            <span>
                <i class="bi bi-collection"></i>
                <strong>{{ $bukus->total() }}</strong> buku ditemukan
            </span>
            <span class="result-range">
                {{ $bukus->firstItem() ?? 0 }} - {{ $bukus->lastItem() ?? 0 }} dari {{ $bukus->total() }}
            </span>
        </div>

        <!-- Books Grid -->
        <div class="books-grid">
            @forelse ($bukus as $index => $buku)
            <div class="book-card" data-aos="fade-up" data-aos-delay="{{ ($index % 8) * 50 }}">
                <div class="book-cover">
                    @if($buku->image)
                        <img src="{{ asset('storage/' . $buku->image) }}" alt="{{ $buku->judul }}">
                    @else
                        <div class="book-cover-empty">
                            <i class="bi bi-book"></i>
                        </div>
                    @endif
                    <div class="book-overlay">
                        <button class="btn-view" data-bs-toggle="modal" data-bs-target="#modal{{ $buku->id }}">
                            <i class="bi bi-eye"></i>
                            Lihat Detail
                        </button>
                    </div>
                    <div class="stock-badge stock-{{ $buku->jumlah > 10 ? 'high' : ($buku->jumlah > 0 ? 'low' : 'empty') }}">
                        @if($buku->jumlah > 0)
                            {{ $buku->jumlah }}
                        @else
                            Habis
                        @endif
                    </div>
                </div>
                <div class="book-info">
                    <div class="book-category">{{ $buku->kategori ? $buku->kategori->nama : 'Uncategorized' }}</div>
                    <h3 class="book-title">{{ $buku->judul }}</h3>
                    <div class="book-meta">
                        <div class="meta-item">
                            <i class="bi bi-person"></i>
                            {{ Str::limit($buku->penulis, 25) }}
                        </div>
                        <div class="meta-item">
                            <i class="bi bi-calendar3"></i>
                            {{ $buku->tahun }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Detail -->
            <div class="modal fade" id="modal{{ $buku->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="bi bi-info-circle"></i>
                                Detail Buku
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-4">
                                <div class="col-md-5">
                                    <div class="modal-image">
                                        @if($buku->image)
                                            <img src="{{ asset('storage/' . $buku->image) }}" alt="{{ $buku->judul }}">
                                        @else
                                            <div class="modal-image-empty">
                                                <i class="bi bi-book"></i>
                                                <span>Tidak ada gambar</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="stock-status {{ $buku->jumlah > 0 ? 'available' : 'unavailable' }}">
                                        <i class="bi bi-{{ $buku->jumlah > 0 ? 'check-circle-fill' : 'x-circle-fill' }}"></i>
                                        <div>
                                            <strong>{{ $buku->jumlah > 0 ? 'Tersedia' : 'Tidak Tersedia' }}</strong>
                                            <span>{{ $buku->jumlah > 0 ? $buku->jumlah . ' eksemplar tersedia' : 'Stok sedang habis' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <h2 class="detail-title">{{ $buku->judul }}</h2>
                                    <div class="detail-list">
                                        <div class="detail-row">
                                            <div class="detail-label">
                                                <i class="bi bi-tag"></i>
                                                Kategori
                                            </div>
                                            <div class="detail-value">
                                                <span class="category-tag">{{ $buku->kategori ? $buku->kategori->nama : 'Belum dikategorikan' }}</span>
                                            </div>
                                        </div>
                                        <div class="detail-row">
                                            <div class="detail-label">
                                                <i class="bi bi-person"></i>
                                                Penulis
                                            </div>
                                            <div class="detail-value">{{ $buku->penulis }}</div>
                                        </div>
                                        <div class="detail-row">
                                            <div class="detail-label">
                                                <i class="bi bi-building"></i>
                                                Penerbit
                                            </div>
                                            <div class="detail-value">{{ $buku->penerbit }}</div>
                                        </div>
                                        <div class="detail-row">
                                            <div class="detail-label">
                                                <i class="bi bi-calendar3"></i>
                                                Tahun Terbit
                                            </div>
                                            <div class="detail-value">{{ $buku->tahun }}</div>
                                        </div>
                                        @if($buku->isbn)
                                        <div class="detail-row">
                                            <div class="detail-label">
                                                <i class="bi bi-upc"></i>
                                                ISBN
                                            </div>
                                            <div class="detail-value">{{ $buku->isbn }}</div>
                                        </div>
                                        @endif
                                        <div class="detail-row">
                                            <div class="detail-label">
                                                <i class="bi bi-box"></i>
                                                Stok
                                            </div>
                                            <div class="detail-value">
                                                <span class="stock-tag stock-{{ $buku->jumlah > 10 ? 'high' : ($buku->jumlah > 0 ? 'low' : 'empty') }}">
                                                    {{ $buku->jumlah > 0 ? $buku->jumlah . ' tersedia' : 'Habis' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @empty
            <div class="empty-state" data-aos="fade-up">
                <i class="bi bi-inbox"></i>
                <h3>Tidak Ada Hasil</h3>
                <p>Tidak ada buku yang sesuai dengan pencarian Anda</p>
                <a href="{{ route('buku.katalog') }}" class="btn-reset-search">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset Pencarian
                </a>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($bukus->hasPages())
        <div class="pagination-wrapper" data-aos="fade-up">
            <ul class="pagination">
                {{-- Previous Button --}}
                @if ($bukus->onFirstPage())
                    <li class="page-item disabled">
                        <a class="page-link" href="#"><i class="bi bi-chevron-left"></i></a>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $bukus->previousPageUrl() }}"><i class="bi bi-chevron-left"></i></a>
                    </li>
                @endif

                {{-- Page Numbers --}}
                @foreach(range(1, $bukus->lastPage()) as $page)
                    @if($page == $bukus->currentPage())
                        <li class="page-item active">
                            <a class="page-link" href="#">{{ $page }}</a>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $bukus->url($page) }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach

                {{-- Next Button --}}
                @if ($bukus->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $bukus->nextPageUrl() }}"><i class="bi bi-chevron-right"></i></a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <a class="page-link" href="#"><i class="bi bi-chevron-right"></i></a>
                    </li>
                @endif
            </ul>
        </div>
        @endif

    </div>
</div>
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
<style>
:root {
    /* Color Palette dengan aturan 60-30-10 */
    --primary-60: #d9f0ff;      /* Alice Blue - 60% (Background utama) */
    --secondary-30: #a3d5ff;    /* Sky Blue - 30% (Elemen sekunder) */
    --accent-10: #83c9f4;       /* Sky Blue 2 - 10% (Aksen/CTA) */
    
    /* Supporting Colors */
    --text-primary: #1e3a5f;
    --text-secondary: #4a6fa5;
    --success: #22C55E;
    --danger: #EF4444;
    --warning: #F97316;
    --border: #b8dff5;
}

.catalog-container {
    background: var(--primary-60);
    min-height: 100vh;
    padding: 2rem 0;
}

/* Page Header */
.page-header {
    text-align: center;
    margin-bottom: 2rem;
}

.page-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

.page-header p {
    color: var(--text-secondary);
    font-size: 1.1rem;
}

/* Search Section - 30% */
.search-section {
    background: white;
    padding: 2rem;
    border-radius: 20px;
    box-shadow: 0 4px 20px rgba(163, 213, 255, 0.4);
    margin-bottom: 2rem;
    border: 3px solid var(--secondary-30);
}

.search-input-group,
.category-select-wrapper {
    position: relative;
}

.search-icon,
.category-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--accent-10);
    font-size: 1.2rem;
    z-index: 2;
}

.search-input,
.category-select {
    width: 100%;
    padding: 14px 16px 14px 48px;
    border: 2px solid var(--border);
    border-radius: 15px;
    font-size: 1rem;
    transition: all 0.3s;
    background: var(--primary-60);
}

.search-input:focus,
.category-select:focus {
    outline: none;
    border-color: var(--accent-10);
    background: white;
    box-shadow: 0 0 0 4px rgba(131, 201, 244, 0.1);
}

.category-select {
    appearance: none;
    background-color: var(--primary-60);
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%2383c9f4' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
    cursor: pointer;
}

.search-actions {
    display: flex;
    gap: 12px;
}

/* Buttons - 10% Accent */
.btn-search {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 24px;
    background: var(--accent-10);
    color: white;
    border: none;
    border-radius: 15px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s;
    box-shadow: 0 4px 12px rgba(131, 201, 244, 0.3);
}

.btn-search:hover {
    background: #6ab8e8;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(131, 201, 244, 0.5);
}

.btn-reset {
    width: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border: 2px solid var(--secondary-30);
    border-radius: 15px;
    color: var(--accent-10);
    cursor: pointer;
    transition: all 0.3s;
}

.btn-reset:hover {
    background: var(--secondary-30);
    color: white;
    transform: translateY(-2px);
}

/* Result Info */
.result-info {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.5rem;
    background: white;
    border-radius: 15px;
    margin-bottom: 2rem;
    border: 2px solid var(--secondary-30);
    box-shadow: 0 2px 10px rgba(163, 213, 255, 0.3);
}

.result-info strong {
    color: var(--accent-10);
    font-size: 1.2rem;
}

.result-info i {
    color: var(--accent-10);
    margin-right: 8px;
}

/* Books Grid */
.books-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 1.5rem;
    margin-bottom: 3rem;
}

/* Book Card */
.book-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(163, 213, 255, 0.3);
    transition: all 0.4s;
    border: 2px solid transparent;
}

.book-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 8px 30px rgba(131, 201, 244, 0.5);
    border-color: var(--accent-10);
}

.book-cover {
    position: relative;
    width: 100%;
    height: 320px;
    background: linear-gradient(135deg, var(--primary-60), var(--secondary-30));
    overflow: hidden;
}

.book-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}

.book-card:hover .book-cover img {
    transform: scale(1.1);
}

.book-cover-empty {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: var(--secondary-30);
    opacity: 0.4;
}

.book-cover-empty i {
    font-size: 4rem;
}

.book-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 20px;
    background: linear-gradient(to top, rgba(131, 201, 244, 0.95), transparent);
    opacity: 0;
    transition: opacity 0.4s;
}

.book-card:hover .book-overlay {
    opacity: 1;
}

.btn-view {
    width: 100%;
    padding: 12px;
    background: white;
    color: var(--accent-10);
    border: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.95rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.3s;
}

.btn-view:hover {
    background: var(--accent-10);
    color: white;
    transform: scale(1.05);
}

.stock-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    padding: 8px 16px;
    border-radius: 25px;
    font-size: 0.85rem;
    font-weight: 700;
    backdrop-filter: blur(10px);
    box-shadow: 0 3px 10px rgba(0,0,0,0.3);
}

.stock-high {
    background: rgba(34, 197, 94, 0.95);
    color: white;
}

.stock-low {
    background: rgba(249, 115, 22, 0.95);
    color: white;
}

.stock-empty {
    background: rgba(239, 68, 68, 0.95);
    color: white;
}

.book-info {
    padding: 1.5rem;
}

.book-category {
    display: inline-block;
    padding: 6px 14px;
    background: var(--secondary-30);
    color: white;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-bottom: 12px;
}

.book-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 12px;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 3em;
}

.book-meta {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.9rem;
    color: var(--text-secondary);
}

.meta-item i {
    color: var(--accent-10);
    font-size: 1rem;
}

/* Modal */
.modal-content {
    border-radius: 25px;
    border: 3px solid var(--secondary-30);
    overflow: hidden;
}

.modal-header {
    background: linear-gradient(135deg, var(--accent-10), var(--secondary-30));
    color: white;
    padding: 1.5rem 2rem;
    border: none;
}

.modal-title {
    font-size: 1.4rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 0;
}

.btn-close {
    filter: brightness(0) invert(1);
}

.modal-body {
    padding: 2rem;
    background: var(--primary-60);
}

.modal-image {
    width: 100%;
    height: 380px;
    border-radius: 15px;
    overflow: hidden;
    margin-bottom: 1.5rem;
    border: 3px solid var(--secondary-30);
}

.modal-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.modal-image-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    background: white;
    color: var(--secondary-30);
}

.modal-image-empty i {
    font-size: 3.5rem;
    opacity: 0.3;
    margin-bottom: 10px;
}

.stock-status {
    padding: 1.2rem;
    border-radius: 15px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.stock-status.available {
    background: #DCFCE7;
    border: 2px solid var(--success);
}

.stock-status.available i {
    font-size: 1.8rem;
    color: var(--success);
}

.stock-status.unavailable {
    background: #FEE2E2;
    border: 2px solid var(--danger);
}

.stock-status.unavailable i {
    font-size: 1.8rem;
    color: var(--danger);
}

.stock-status strong {
    display: block;
    font-size: 1.1rem;
    margin-bottom: 4px;
    color: var(--text-primary);
}

.stock-status span {
    font-size: 0.9rem;
    color: var(--text-secondary);
}

.detail-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 1.5rem;
}

.detail-list {
    background: white;
    padding: 1.5rem;
    border-radius: 15px;
    border: 2px solid var(--secondary-30);
}

.detail-row {
    display: flex;
    padding: 1rem 0;
    border-bottom: 2px solid var(--border);
}

.detail-row:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.detail-label {
    width: 140px;
    flex-shrink: 0;
    font-weight: 600;
    color: var(--text-secondary);
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.95rem;
}

.detail-label i {
    color: var(--accent-10);
    font-size: 1.1rem;
}

.detail-value {
    flex: 1;
    color: var(--text-primary);
    font-weight: 500;
}

.category-tag {
    display: inline-block;
    padding: 8px 16px;
    background: var(--secondary-30);
    color: white;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.9rem;
}

.stock-tag {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.9rem;
}

.stock-tag.stock-high {
    background: #DCFCE7;
    color: var(--success);
    border: 2px solid var(--success);
}

.stock-tag.stock-low {
    background: #FFEDD5;
    color: var(--warning);
    border: 2px solid var(--warning);
}

.stock-tag.stock-empty {
    background: #FEE2E2;
    color: var(--danger);
    border: 2px solid var(--danger);
}

/* Empty State */
.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: 20px;
    border: 3px dashed var(--secondary-30);
}

.empty-state i {
    font-size: 5rem;
    color: var(--secondary-30);
    opacity: 0.3;
    margin-bottom: 1.5rem;
}

.empty-state h3 {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 10px;
}

.empty-state p {
    color: var(--text-secondary);
    margin-bottom: 1.5rem;
    font-size: 1.1rem;
}

.btn-reset-search {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 28px;
    background: var(--accent-10);
    color: white;
    text-decoration: none;
    border-radius: 15px;
    font-weight: 600;
    transition: all 0.3s;
    box-shadow: 0 4px 12px rgba(131, 201, 244, 0.3);
}

.btn-reset-search:hover {
    background: #6ab8e8;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(131, 201, 244, 0.5);
}

/* Pagination */
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 2rem;
}

.pagination {
    display: flex;
    gap: 10px;
}

.page-link {
    min-width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid var(--secondary-30);
    border-radius: 12px;
    color: var(--text-primary);
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
    background: white;
}

.page-link:hover {
    background: var(--accent-10);
    border-color: var(--accent-10);
    color: white;
    transform: translateY(-2px);
}

.page-item.active .page-link {
    background: var(--accent-10);
    border-color: var(--accent-10);
    color: white;
}

.page-item.disabled .page-link {
    opacity: 0.5;
    cursor: not-allowed;
}

.page-item.disabled .page-link:hover {
    background: white;
    color: var(--text-primary);
    transform: none;
}

/* Responsive */
@media (max-width: 768px) {
    .books-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1rem;
    }

    .detail-row {
        flex-direction: column;
        gap: 8px;
    }

    .detail-label {
        width: 100%;
    }

    .page-header h1 {
        font-size: 2rem;
    }
}

@media (max-width: 576px) {
    .books-grid {
        grid-template-columns: 1fr;
    }

    .search-actions {
        flex-direction: column;
    }

    .btn-reset {
        width: 100%;
    }
}
</style>
<!-- Bootstrap JS Bundle (WAJIB untuk modal, dropdown, dll) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js" defer></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });
        }
    });
</script>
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
