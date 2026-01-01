@extends('layouts.app')

@section('title', 'Dashboard – FutureLib')

@push('css')
<style>
:root{
    --primary-60: #d9f0ff;
    --secondary-30: #a3d5ff;
    --accent-10: #83c9f4;
    --text-primary: #003366;
    --text-secondary: #4a6fa5;
}
body{ background: var(--primary-60); }

/* glass card */
.glass-card{
    background: rgba(255,255,255,.75);
    backdrop-filter: blur(6px);
    border-radius: 1.25rem;
    border: 1px solid rgba(255,255,255,.4);
    box-shadow: 0 8px 32px rgba(163,213,255,.3);
    transition: .4s;
}
.glass-card:hover{ transform: translateY(-4px); }

/* tombol FutureLib */
.btn-main{
    background: var(--accent-10);
    color: var(--text-primary);
    border: none;
    padding: .55rem 1.5rem;
    border-radius: 2rem;
    font-weight: 600;
    transition: .3s;
}
.btn-main:hover{
    background: var(--text-primary);
    color: #fff;
    transform: translateY(-2px);
}

/* chart container */
.chart-box{
    background: #fff;
    border-radius: 1.25rem;
    box-shadow: 0 4px 20px rgba(163,213,255,.25);
    padding: 1.5rem;
}
</style>
@endpush

@section('content')
<div class="container py-5">

    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-down">
        <h3 class="fw-bold text-primary-custom"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h3>
        <a href="{{ route('pinjam.index') }}" class="btn btn-main shadow">
            <i class="bi bi-arrow-right"></i> Ke Peminjaman
        </a>
    </div>

    {{-- statistik glass --}}
    <div class="row g-4 mb-5" data-aos="fade-up">
        <div class="col-md-3">
            <div class="glass-card p-4 text-center">
                <i class="bi bi-people fs-1 text-info"></i>
                <h5 class="mt-2">Total Users</h5>
                <h2 class="fw-bold text-primary">{{ $totalUsers }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 text-center">
                <i class="bi bi-book fs-1 text-success"></i>
                <h5 class="mt-2">Total Buku</h5>
                <h2 class="fw-bold text-primary">{{ $totalBuku }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 text-center">
                <i class="bi bi-arrow-clockwise fs-1 text-warning"></i>
                <h5 class="mt-2">Sedang Dipinjam</h5>
                <h2 class="fw-bold text-primary">{{ $dipinjam }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 text-center">
                <i class="bi bi-check2-circle fs-1 text-secondary"></i>
                <h5 class="mt-2">Sudah Kembali</h5>
                <h2 class="fw-bold text-primary">{{ $dikembalikan }}</h2>
            </div>
        </div>
    </div>

    {{-- diagram batang & donut --}}
    <div class="row g-4" data-aos="fade-up">
        <div class="col-md-8">
            <div class="chart-box">
                <h5 class="fw-semibold mb-3">Peminjaman 7 Hari Terakhir</h5>
                <canvas id="barChart" height="100"></canvas>
            </div>
        </div>
        <div class="col-md-4">
            <div class="chart-box">
                <h5 class="fw-semibold mb-3">Perbandingan Status</h5>
                <canvas id="donutChart"></canvas>
            </div>
        </div>
    </div>

</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
/* data dari controller (blade → js) */
const label7 = @json($label7);
const data7  = @json($data7);
const totalPin = {{ $dipinjam }};
const totalKem = {{ $dikembalikan }};

/* batang */
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: label7,
        datasets: [{
            label: 'Jumlah Pinjam',
            data: data7,
            backgroundColor: '#83c9f4',
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

/* donut */
new Chart(document.getElementById('donutChart'), {
    type: 'doughnut',
    data: {
        labels: ['Dipinjam', 'Dikembalikan'],
        datasets: [{
            data: [totalPin, totalKem],
            backgroundColor: ['#F97316', '#22C55E'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>
@endpush