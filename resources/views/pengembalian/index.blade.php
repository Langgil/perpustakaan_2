@extends('layouts.app')

@section('title', 'Pengembalian Buku')

@section('content')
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
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .pengembalian-container {
        padding: 2rem 0;
        min-height: 100vh;
    }

    /* Page Header */
    .page-header {
        background: linear-gradient(135deg, var(--accent-10), var(--secondary-30));
        color: white;
        padding: 2rem;
        border-radius: 20px;
        margin-bottom: 2rem;
        box-shadow: 0 8px 32px rgba(131, 201, 244, 0.4);
    }
    
    .page-header h3 {
        margin: 0;
        font-weight: 700;
        font-size: 2rem;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-header i {
        font-size: 2.2rem;
    }

    /* Search Card */
    .search-card {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(163, 213, 255, 0.3);
        margin-bottom: 2rem;
        border: 3px solid var(--secondary-30);
    }

    .search-icon-wrapper {
        position: relative;
    }

    .search-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--accent-10);
        font-size: 1.2rem;
        z-index: 2;
    }

    .form-label {
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }
    
    .form-control {
        border: 2px solid var(--border);
        border-radius: 12px;
        background: var(--primary-60);
        transition: all 0.3s;
        padding: 0.75rem 1rem 0.75rem 3rem;
        font-size: 0.95rem;
    }
    
    .form-control:focus {
        background: white;
        border-color: var(--accent-10);
        box-shadow: 0 0 0 4px rgba(131, 201, 244, 0.1);
        outline: none;
    }

    .btn-search {
        width: 100%;
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, var(--accent-10), var(--secondary-30));
        border: none;
        border-radius: 12px;
        color: white;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(131, 201, 244, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .btn-search:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(131, 201, 244, 0.5);
    }

    .btn-reset {
        width: 100%;
        padding: 0.75rem 1.5rem;
        background: white;
        border: 2px solid var(--secondary-30);
        border-radius: 12px;
        color: var(--accent-10);
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-reset:hover {
        background: var(--secondary-30);
        color: white;
        transform: translateY(-2px);
    }

    /* Alert */
    .alert {
        border-radius: 15px;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
        animation: slideDown 0.5s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Section Card */
    .section-card {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(163, 213, 255, 0.3);
        margin-bottom: 2rem;
        border: 2px solid var(--border);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .section-title {
        color: var(--text-primary);
        font-weight: 700;
        font-size: 1.5rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title i {
        color: var(--accent-10);
        font-size: 1.7rem;
    }

    .badge-count {
        background: var(--accent-10);
        color: white;
        padding: 0.4rem 1rem;
        border-radius: 25px;
        font-size: 0.9rem;
        font-weight: 700;
        box-shadow: 0 3px 10px rgba(131, 201, 244, 0.3);
    }

    .btn-print {
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, var(--accent-10), var(--secondary-30));
        border: none;
        border-radius: 12px;
        color: white;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(131, 201, 244, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-print:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(131, 201, 244, 0.5);
        color: white;
    }

    /* Table */
    .table-wrapper {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(163, 213, 255, 0.2);
    }

    .table {
        margin: 0;
    }

    .table thead {
        background: linear-gradient(135deg, var(--secondary-30), var(--accent-10));
        color: white;
    }
    
    .table thead th {
        padding: 1.2rem 1rem;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        border: none;
        white-space: nowrap;
    }
    
    .table tbody td {
        padding: 1.2rem 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f0f5f9;
        color: var(--text-primary);
    }
    
    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .table tbody tr {
        transition: all 0.3s;
    }

    .table tbody tr:hover {
        background: rgba(131, 201, 244, 0.05);
    }

    .table .fw-semibold {
        color: var(--text-primary);
        font-weight: 600;
    }

    /* Button Kembalikan */
    .btn-return {
        padding: 0.6rem 1.2rem;
        background: linear-gradient(135deg, var(--success), #16a34a);
        border: none;
        border-radius: 10px;
        color: white;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s;
        box-shadow: 0 3px 10px rgba(34, 197, 94, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }
    
    .btn-return:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(34, 197, 94, 0.4);
        color: white;
    }

    .btn-return:disabled {
        background: #ccc;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .btn-return:disabled:hover {
        transform: none;
        box-shadow: none;
    }

    /* Text Deleted */
    .text-deleted {
        color: var(--danger);
        font-style: italic;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        color: var(--text-secondary);
    }

    .empty-state i {
        font-size: 4rem;
        color: var(--secondary-30);
        opacity: 0.3;
        margin-bottom: 1rem;
        display: block;
    }

    .empty-state h5 {
        color: var(--text-primary);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: var(--text-secondary);
        margin: 0;
    }

    /* Pagination */
    .pagination {
        margin-top: 1.5rem;
        justify-content: center;
        gap: 8px;
    }
    
    .pagination .page-link {
        border-radius: 10px;
        border: 2px solid var(--border);
        color: var(--text-primary);
        padding: 0.6rem 1rem;
        font-weight: 600;
        transition: all 0.3s;
        background: white;
    }
    
    .pagination .page-link:hover {
        background: var(--accent-10);
        color: white;
        border-color: var(--accent-10);
        transform: translateY(-2px);
    }
    
    .pagination .page-item.active .page-link {
        background: var(--accent-10);
        border-color: var(--accent-10);
        color: white;
    }

    .pagination .page-item.disabled .page-link {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .pagination .page-item.disabled .page-link:hover {
        background: white;
        color: var(--text-primary);
        transform: none;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .page-header h3 {
            font-size: 1.5rem;
        }

        .section-title {
            font-size: 1.2rem;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .table {
            min-width: 600px;
        }
    }
</style>

<div class="pengembalian-container">
    <div class="container">

        {{-- Page Header --}}
        <div class="page-header" data-aos="fade-down">
            <h3>
                <i class="bi bi-arrow-return-left"></i>
                Pengembalian Buku
            </h3>
        </div>

        {{-- Alert Success --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" data-aos="fade-down">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        
        {{-- Alert Error --}}
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert" data-aos="fade-down">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        {{-- Search & Filter --}}
        <div class="search-card" data-aos="fade-up">
            <form method="GET" action="{{ route('pengembalian.index') }}" class="row g-3">

                {{-- Search Judul --}}
                <div class="col-md-5">
                    <label class="form-label">
                        <i class="bi bi-book me-1"></i>
                        Cari Judul Buku
                    </label>
                    <div class="search-icon-wrapper">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="judul"
                               class="form-control"
                               placeholder="Masukkan judul buku..."
                               value="{{ request('judul') }}">
                    </div>
                </div>

                {{-- Search Peminjam --}}
                <div class="col-md-5">
                    <label class="form-label">
                        <i class="bi bi-person me-1"></i>
                        Cari Nama Peminjam
                    </label>
                    <div class="search-icon-wrapper">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="peminjam"
                               class="form-control"
                               placeholder="Masukkan nama peminjam..."
                               value="{{ request('peminjam') }}">
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn-search">
                        <i class="bi bi-search"></i>
                        Cari
                    </button>
                </div>

                {{-- Reset Button --}}
                @if(request()->hasAny(['judul','peminjam']))
                <div class="col-12">
                    <a href="{{ route('pengembalian.index') }}" class="btn-reset">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset Pencarian
                    </a>
                </div>
                @endif

            </form>
        </div>

        {{-- Daftar Buku yang Belum Dikembalikan --}}
        <div class="section-card" data-aos="fade-up">
            <div class="section-header">
                <h4 class="section-title">
                    <i class="bi bi-book-half"></i>
                    Daftar Buku Belum Dikembalikan
                    @if($pinjam->total() > 0)
                    <span class="badge-count">{{ $pinjam->total() }}</span>
                    @endif
                </h4>
            </div>
            
            <div class="table-wrapper">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width:5%">#</th>
                                <th style="width:35%">Judul Buku</th>
                                <th style="width:20%">Peminjam</th>
                                <th style="width:20%">Tanggal Pinjam</th>
                                <th style="width:20%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pinjam as $index => $p)
                            <tr>
                                <td class="text-center">{{ $pinjam->firstItem() + $index }}</td>
                                <td>
                                    @if($p->buku)
                                        <span class="fw-semibold">{{ $p->buku->judul }}</span>
                                    @else
                                        <span class="text-deleted">
                                            <i class="bi bi-exclamation-triangle-fill"></i>
                                            Buku Dihapus
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $p->user->name ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') }}</td>
                                <td class="text-center">
                                    @if($p->buku)
                                        <a href="{{ route('pengembalian.pilih', $p->id) }}" class="btn-return">
                                            <i class="bi bi-check-circle"></i>
                                            Kembalikan
                                        </a>
                                    @else
                                        <button class="btn-return" disabled title="Buku sudah dihapus">
                                            <i class="bi bi-x-circle"></i>
                                            Tidak Tersedia
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <h5>Tidak Ada Data</h5>
                                        <p>Tidak ada buku yang sedang dipinjam saat ini</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            {{-- Pagination untuk Pinjam --}}
            @if($pinjam->hasPages())
            <div class="d-flex justify-content-center">
                {{ $pinjam->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
            @endif

        </div>

        {{-- Riwayat Pengembalian --}}
        <div class="section-card" data-aos="fade-up" data-aos-delay="100">
            <div class="section-header">
                <h4 class="section-title">
                    <i class="bi bi-clock-history"></i>
                    Riwayat Pengembalian
                    @if($history->total() > 0)
                    <span class="badge-count">{{ $history->total() }}</span>
                    @endif
                </h4>
                <a href="{{ route('pengembalian.cetak') }}" class="btn-print" target="_blank">
                    <i class="bi bi-printer"></i>
                    Cetak PDF
                </a>
            </div>
            
            <div class="table-wrapper">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width:5%">#</th>
                                <th style="width:35%">Judul Buku</th>
                                <th style="width:20%">Peminjam</th>
                                <th style="width:20%">Tanggal Pinjam</th>
                                <th style="width:20%">Tanggal Kembali</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($history as $index => $h)
                            <tr>
                                <td class="text-center">{{ $history->firstItem() + $index }}</td>
                                <td>
                                    @if($h->pinjam && $h->pinjam->buku)
                                        <span class="fw-semibold">{{ $h->pinjam->buku->judul }}</span>
                                    @else
                                        <span class="text-deleted">
                                            <i class="bi bi-exclamation-triangle-fill"></i>
                                            Buku Dihapus
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $h->pinjam->user->name ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($h->pinjam->tgl_pinjam)->format('d M Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($h->tgl_kembali)->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <h5>Belum Ada Riwayat</h5>
                                        <p>Belum ada riwayat pengembalian buku</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            {{-- Pagination untuk History --}}
            @if($history->hasPages())
            <div class="d-flex justify-content-center">
                {{ $history->links('pagination::bootstrap-5') }}
            </div>
            @endif

        </div>

    </div>
</div>

{{-- AOS Animation --}}
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ 
        duration: 800, 
        easing: 'ease-in-out', 
        once: true 
    });

    // Auto dismiss alerts after 5 seconds
    setTimeout(function() {
        let alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
</script>
@endsection