@extends('layouts.app')

@section('title', 'Proses Pengembalian')

@section('content')


<div class="main-wrapper mt-5">
    <div class="container">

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

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-down">
            <h3 class="text-dark"><i class="bi bi-check-circle me-2"></i>Proses Pengembalian Buku</h3>
        </div>

        {{-- Form Pengembalian --}}
        <div class="glass-card p-4" data-aos="fade-up">
            <div class="table-glass">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <tbody>
                            <tr>
                                <th style="width:30%">Judul Buku</th>
                                <td><td>{{ $pinjam->buku?->judul ?? 'Buku tidak ditemukan' }}</td></td>
                            </tr>
                            <tr>
                                <th>Peminjam</th>
                                <td>{{ $pinjam->user->name }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Pinjam</th>
                                <td>{{ \Carbon\Carbon::parse($pinjam->tgl_pinjam)->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <th>Jatuh Tempo</th>
                                <td>{{ \Carbon\Carbon::parse($pinjam->tgl_kembali)->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if($terlambat)
                                        <span class="badge bg-danger">Terlambat</span>
                                    @else
                                        <span class="badge bg-success">Tepat Waktu</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Denda</th>
                                <td id="denda">Rp {{ number_format($denda, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <form action="{{ route('pengembalian.store') }}" method="POST" class="mt-4">
                @csrf
                <input type="hidden" name="pinjam_id" value="{{ $pinjam->id }}">

                <div class="mb-3">
                    <label for="tgl_kembali" class="form-label">Tanggal Kembali</label>
                    <input type="date" name="tgl_kembali" id="tgl_kembali" class="form-control"
                        value="{{ old('tgl_kembali', \Carbon\Carbon::now()->format('Y-m-d')) }}" required
                        onchange="updateDenda()">
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Selesaikan Pengembalian
                </button>
            </form>
        </div>

    </div>
</div>

{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, easing: 'ease-in-out', once: true });

    function updateDenda() {
        const tglKembali = new Date(document.getElementById('tgl_kembali').value);
        const tglJatuhTempo = new Date('{{ $pinjam->tgl_kembali }}');
        const diffTime = tglKembali - tglJatuhTempo;
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        const denda = diffDays > 0 ? diffDays * 1000 : 0;
        document.getElementById('denda').textContent = 'Rp ' + denda.toLocaleString('id-ID');
    }
</script>
@endsection