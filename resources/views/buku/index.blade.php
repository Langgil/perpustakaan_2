@extends('layouts.app')

@section('content')
<style>
    /* Filter bar (katalog style) */
    .filter-bar{
        background: white;
        border-radius: 15px;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
        border: 2px solid var(--secondary-30);
        box-shadow: 0 2px 10px rgba(163,213,255,.3);
    }
    .search-input-group{
        position: relative;
    }
    .search-icon{
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--accent-10);
        font-size: 1.1rem;
        z-index: 2;
    }
    .search-input{
        padding-left: 48px;
        border: 2px solid var(--border);
        border-radius: 12px;
        background: var(--primary-60);
        transition: all .3s;
    }
    .search-input:focus{
        background: white;
        border-color: var(--accent-10);
        box-shadow: 0 0 0 4px rgba(131,201,244,.1);
    }
    /* Stock badge (katalog) */
    .stock-badge{
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: .75rem;
        font-weight: 600;
    }
    .stock-high{ background: #DCFCE7; color: var(--success); border: 1px solid var(--success); }
    .stock-low{ background: #FFEDD5; color: var(--warning); border: 1px solid var(--warning); }
    .stock-empty{ background: #FEE2E2; color: var(--danger); border: 1px solid var(--danger); }
    /* Grid card */
    .grid-card{
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(163,213,255,.3);
        transition: all .4s;
        border: 2px solid transparent;
    }
    .grid-card:hover{
        transform: translateY(-8px);
        box-shadow: 0 8px 30px rgba(131,201,244,.5);
        border-color: var(--accent-10);
    }
    .grid-card img{
        height: 200px;
        object-fit: cover;
        width: 100%;
    }
    .grid-card-body{
        padding: 1rem;
    }
</style>

{{-- Konten --}}
<div class="main-wrapper mt-5">
    <div class="container">

        {{-- Header & Tombol --}}
        <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-down">
            <h3 class="text-dark">Data Buku</h3>
            <div>
                <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#modalImportExcel">
                    <i class="bi bi-file-earmark-excel"></i> Import Excel
                </button>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahBuku">
                    <i class="bi bi-plus-circle"></i> Tambah Buku
                </button>
            </div>
        </div>

        {{-- Filter / Sort Bar (katalog style) --}}
        <div class="filter-bar" data-aos="fade-up">
            <form action="{{ route('buku.index') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-md-4">
                    <div class="search-input-group">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="search" class="form-control search-input" placeholder="Cari judul, penulis, penerbit..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="kategori_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id }}" {{ request('kategori_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="sort" class="form-select">
                        <option value="terbaru" {{ request('sort')=='terbaru' || !request('sort') ? 'selected' : '' }}>Terbaru</option>
                        <option value="judul" {{ request('sort')=='judul' ? 'selected' : '' }}>Judul A-Z</option>
                        <option value="judul_desc" {{ request('sort')=='judul_desc' ? 'selected' : '' }}>Judul Z-A</option>
                        <option value="penulis" {{ request('sort')=='penulis' ? 'selected' : '' }}>Penulis A-Z</option>
                        <option value="tahun" {{ request('sort')=='tahun' ? 'selected' : '' }}>Tahun ↑</option>
                        <option value="tahun_desc" {{ request('sort')=='tahun_desc' ? 'selected' : '' }}>Tahun ↓</option>
                    </select>
                </div>
                <div class="col-md-3 text-end">
                    <button type="submit" class="btn btn-primary w-100">Terapkan</button>
                </div>
            </form>
        </div>

        {{-- Alert --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {!! session('success') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            {!! session('warning') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {!! session('error') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        {{-- Tabel + Stok Badge (katalog style) --}}
        <div class="glass-card p-3" data-aos="fade-up">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-info text-center">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bukus as $b)
                        <tr>
                            <td class="text-center">{{ ($bukus->currentPage()-1)*$bukus->perPage()+$loop->iteration }}</td>
                            <td class="text-center">
                                @if($b->image)
                                    <img src="{{ asset('storage/'.$b->image) }}" width="50" height="70" style="object-fit:cover;border-radius:6px;">
                                @else
                                    <i class="bi bi-book" style="font-size:2rem;color:var(--secondary-30);"></i>
                                @endif
                            </td>
                            <td><strong>{{ $b->judul }}</strong></td>
                            <td>{{ $b->penulis }}</td>
                            <td>{{ $b->penerbit }}</td>
                            <td class="text-center">{{ $b->tahun }}</td>
                            <td class="text-center">
                                @if($b->jumlah > 10)
                                    <span class="stock-badge stock-high">{{ $b->jumlah }}</span>
                                @elseif($b->jumlah > 0)
                                    <span class="stock-badge stock-low">{{ $b->jumlah }}</span>
                                @else
                                    <span class="stock-badge stock-empty">Habis</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-primary me-1" data-bs-toggle="modal" data-bs-target="#modalQuickView{{ $b->id }}">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <a href="{{ route('buku.edit',$b->id) }}" class="btn btn-sm btn-warning me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('buku.destroy',$b->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus buku ini?')" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="text-center text-muted">Tidak ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center">
                {{ $bukus->links('pagination::bootstrap-5') }}
            </div>
        </div>

    </div>
</div>

{{-- Modal Quick View - Semua modal di luar tabel --}}
@foreach($bukus as $b)
<div class="modal fade" id="modalQuickView{{ $b->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="bi bi-info-circle"></i> Detail Buku</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-4 text-center">
                        @if($b->image)
                            <img src="{{ asset('storage/'.$b->image) }}" class="img-fluid rounded shadow" style="max-height: 300px; object-fit: cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light rounded" style="height: 300px;">
                                <i class="bi bi-book display-1 text-secondary"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <h5 class="fw-bold text-dark mb-3">{{ $b->judul }}</h5>
                        
                        <div class="mb-2">
                            <i class="bi bi-person-fill text-info me-2"></i>
                            <strong>Penulis:</strong> {{ $b->penulis }}
                        </div>
                        
                        <div class="mb-2">
                            <i class="bi bi-building text-info me-2"></i>
                            <strong>Penerbit:</strong> {{ $b->penerbit }}
                        </div>
                        
                        <div class="mb-2">
                            <i class="bi bi-calendar-event text-info me-2"></i>
                            <strong>Tahun Terbit:</strong> {{ $b->tahun }}
                        </div>
                        
                        <div class="mb-3">
                            <i class="bi bi-tag-fill text-info me-2"></i>
                            <strong>Kategori:</strong> <span class="badge bg-info">{{ $b->kategori->nama }}</span>
                        </div>
                        
                        <div class="mb-2">
                            <i class="bi bi-box-seam text-info me-2"></i>
                            <strong>Stok:</strong>
                            @if($b->jumlah > 10)
                                <span class="stock-badge stock-high">{{ $b->jumlah }} tersedia</span>
                            @elseif($b->jumlah > 0)
                                <span class="stock-badge stock-low">{{ $b->jumlah }} tersedia</span>
                            @else
                                <span class="stock-badge stock-empty">Habis</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endforeach

<!-- Modal Import -->
<div class="modal fade" id="modalImportExcel" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-file-earmark-excel"></i> Import Excel</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('buku.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info mb-3">
                        Header wajib: <code>kategori | judul | penulis | penerbit | tahun | jumlah</code>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pilih File <span class="text-danger">*</span></label>
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                        <small class="text-muted">Max 2MB</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success"><i class="bi bi-upload"></i> Import</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambahBuku" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Buku</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Kategori <span class="text-danger">*</span></label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategori as $k)
                                <option value="{{ $k->id }}">{{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Judul <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Penulis <span class="text-danger">*</span></label>
                        <input type="text" name="penulis" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Penerbit <span class="text-danger">*</span></label>
                        <input type="text" name="penerbit" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Tahun <span class="text-danger">*</span></label>
                        <input type="number" name="tahun" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Jumlah <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Gambar</label>
                        <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                    </div>
                    <div class="text-center">
                        <img id="preview" src="#" width="120" style="display:none;border-radius:6px;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, easing: 'ease-in-out', once: true });

    // Preview gambar tambah buku
    function previewImage(e){
        const img = document.getElementById('preview');
        img.src = URL.createObjectURL(e.target.files[0]);
        img.style.display = 'block';
    }
</script>
@endsection