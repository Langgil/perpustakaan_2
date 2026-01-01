@extends('layouts.app')

@section('title', 'Edit Peminjaman')

@section('content')
<div class="main-wrapper mt-5">
    <div class="container">
        <div class="glass-card p-4" data-aos="fade-up">
            <h3 class="text-dark mb-4"><i class="bi bi-pencil-square me-2"></i>Edit Peminjaman</h3>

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

            <form action="{{ route('pinjam.update', $pinjam->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Anggota</label>
                        <select name="user_id" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            @foreach($anggotas as $a)
                                <option value="{{ $a->id }}" {{ $pinjam->user_id == $a->id ? 'selected' : '' }}>{{ $a->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Buku</label>
                        <select name="buku_id" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            @foreach($bukus as $b)
                                <option value="{{ $b->id }}" {{ $pinjam->buku_id == $b->id ? 'selected' : '' }}>{{ $b->judul }} (Stok: {{ $b->jumlah }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Pinjam</label>
                        <input type="date" name="tgl_pinjam" class="form-control" value="{{ \Carbon\Carbon::parse($pinjam->tgl_pinjam)->format('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Kembali (Otomatis 7 hari)</label>
                        <input type="date" class="form-control" value="{{ \Carbon\Carbon::parse($pinjam->tgl_kembali)->format('Y-m-d') }}" readonly>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('pinjam.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection