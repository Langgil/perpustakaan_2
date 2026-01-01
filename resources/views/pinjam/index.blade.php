@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')
<style>
    .badge-status-dipinjam { background: var(--warning); color: #fff; }
    .badge-status-dikembalikan { background: var(--success); }
</style>

<div class="main-wrapper mt-5">
    <div class="container">

        {{-- Header & Tombol --}}
        <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-down">
            <h3 class="text-dark"><i class="bi bi-book-fill me-2"></i>Data Peminjaman</h3>
            @if(in_array(Auth::user()->role ?? '', ['admin','superadmin']))
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPinjamModal">
                <i class="bi bi-plus-circle"></i> Tambah Peminjaman
            </button>
            @endif
        </div>

        {{-- Filter Bar (mirip katalog style) --}}
        <div class="glass-card p-3 mb-4" data-aos="fade-up">
            <form action="{{ route('pinjam.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label">Cari Peminjaman</label>
                    <div class="search-input-group">
                        <i class="bi bi-search position-absolute ms-3 mt-2" style="color:var(--accent-10);z-index:2;"></i>
                        <input type="text" name="search" class="form-control ps-5" placeholder="Buku / Peminjam / Email" value="{{ request('search') }}">
                    </div>
                </div>
                
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Terapkan</button>
                    @if(request('search') || request('status') || request('sort'))
                        <a href="{{ route('pinjam.index') }}" class="btn btn-secondary w-100">Reset</a>
                    @endif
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
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {!! session('error') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        {{-- Tabel Glass --}}
        <div class="table-glass" data-aos="fade-up">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead>
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Buku</th>
                            <th>Peminjam</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th style="width:15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pinjams as $p)
                        <tr>
                            <td>{{ ($pinjams->currentPage()-1)*$pinjams->perPage()+$loop->iteration }}</td>
                            <td>
                                @if($p->buku)
                                    {{ $p->buku->judul }}
                                @else
                                    <span class="text-danger">
                                        <i class="bi bi-exclamation-triangle"></i> Buku Dihapus
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div>{{ $p->user->name ?? '-' }}</div>
                                <small class="text-muted">{{ $p->user->email ?? '-' }}</small>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tgl_kembali)->format('d M Y') }}</td>
                            <td>
                                @if($p->status == 'pinjam')
                                    <span class="badge badge-status-dipinjam">Dipinjam</span>
                                @else
                                    <span class="badge badge-status-dikembalikan">Dikembalikan</span>
                                @endif
                            </td>
                            <td>
                                @if(in_array(Auth::user()->role ?? '', ['admin','superadmin']))
                                <div class="d-flex justify-content-center gap-1">

                                    {{-- EDIT: admin & superadmin, hanya jika buku masih ada --}}
                                    @if($p->status == 'pinjam' && $p->buku)
                                        <a href="{{ route('pinjam.edit', $p->id) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endif

                                    {{-- HAPUS: hanya superadmin --}}
                                    @if((Auth::user()->role ?? '') === 'superadmin')
                                        <form action="{{ route('pinjam.destroy',$p->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif

                                </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-muted">Belum ada data peminjaman.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center p-3">
                {{ $pinjams->links('pagination::bootstrap-5') }}
            </div>
        </div>

    </div>
</div>

{{-- Modal Tambah (glass) --}}
<div class="modal fade" id="addPinjamModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('pinjam.store') }}" method="POST" id="formPinjam">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Peminjaman</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Anggota</label>
                        <select name="user_id" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            @foreach($anggotas as $a)
                                <option value="{{ $a->id }}">{{ $a->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Buku (Max 3)</label>
                        <div class="bg-light rounded-3 p-3" style="max-height:220px;overflow:auto">
                            @foreach($bukus as $b)
                            <div class="form-check d-flex justify-content-between mb-2">
                                <input class="form-check-input buku-checkbox" type="checkbox" name="buku_id[]" value="{{ $b->id }}">
                                <label class="form-check-label flex-grow-1 ms-2">
                                    {{ $b->judul }}
                                </label>
                                <span class="badge bg-dark bg-opacity-10 text-dark">Stok {{ $b->jumlah }}</span>
                            </div>
                            @endforeach
                        </div>
                        <small id="bukuCounter" class="text-muted">0 buku dipilih</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Pinjam</label>
                        <input type="date" name="tgl_pinjam" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, easing: 'ease-in-out', once: true });

    // Script untuk counter buku
    document.addEventListener('DOMContentLoaded', () => {
        const cbs = document.querySelectorAll('.buku-checkbox');
        const counter = document.getElementById('bukuCounter');
        const update = () => {
            const n = [...cbs].filter(x => x.checked).length;
            counter.textContent = `${n} buku dipilih (Max 3)`;
            cbs.forEach(cb => cb.disabled = !cb.checked && n >= 3);
        };
        cbs.forEach(cb => cb.addEventListener('change', update));
    });
</script>
@endsection