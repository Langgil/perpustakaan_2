@extends('layouts.app')

@section('title', 'Data Pengguna')

@section('content')
 <style>
        .badge-role-super{ background: var(--danger); }
        .badge-role-admin{ background: var(--warning); color: #fff; }
        .badge-role-anggota{ background: var(--text-secondary); }
        /* Modal glass */
        .modal-content{
            border-radius: 15px;
            border: 2px solid var(--secondary-30);
            overflow: hidden;
        }
        .modal-header{
            background: linear-gradient(135deg, var(--accent-10), var(--secondary-30));
            color: white;
        }
        .btn-close-white{ filter: brightness(0) invert(1); }
    </style>


<div class="main-wrapper mt-5">
    <div class="container">

        {{-- Header & Tombol --}}
        <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-down">
            <h3 class="text-dark">Data Pengguna</h3>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="bi bi-person-plus"></i> Tambah Pengguna
            </button>
        </div>

        {{-- Filter Bar (katalog style) --}}
        <div class="glass-card p-3 mb-4" data-aos="fade-up">
            <form action="{{ route('user') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label">Cari Pengguna</label>
                    <div class="search-input-group">
                        <i class="bi bi-search position-absolute ms-3 mt-2" style="color:var(--accent-10);z-index:2;"></i>
                        <input type="text" name="search" class="form-control ps-5" placeholder="Nama / Username / Email" value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Filter Role</label>
                    <select name="role" class="form-select">
                        <option value="">Semua Role</option>
                        <option value="superadmin" {{ request('role')==='superadmin' ? 'selected' : '' }}>Superadmin</option>
                        <option value="admin" {{ request('role')==='admin' ? 'selected' : '' }}>Admin</option>
                        <option value="anggota" {{ request('role')==='anggota' ? 'selected' : '' }}>Anggota</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Urutkan</label>
                    <select name="sort" class="form-select">
                        <option value="name" {{ request('sort')==='name' ? 'selected' : '' }}>Nama A-Z</option>
                        <option value="name_desc" {{ request('sort')==='name_desc' ? 'selected' : '' }}>Nama Z-A</option>
                        <option value="email" {{ request('sort')==='email' ? 'selected' : '' }}>Email A-Z</option>
                        <option value="role" {{ request('sort')==='role' ? 'selected' : '' }}>Role</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Terapkan</button>
                    @if(request('search') || request('role') || request('sort'))
                        <a href="{{ route('user') }}" class="btn btn-secondary w-100">Reset</a>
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

        {{-- Tabel Glass --}}
        <div class="table-glass" data-aos="fade-up">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead>
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Tanggal Dibuat</th>
                            <th style="width:10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td>{{ ($users->currentPage()-1)*$users->perPage()+$loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->role === 'superadmin')
                                    <span class="badge badge-role-super">Superadmin</span>
                                @elseif($user->role === 'admin')
                                    <span class="badge badge-role-admin">Admin</span>
                                @else
                                    <span class="badge badge-role-anggota">Anggota</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td>
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-muted">Belum ada pengguna.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center p-3">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        </div>

    </div>
</div>

{{-- Modal Tambah (glass) --}}
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-person-plus"></i> Tambah Pengguna</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="anggota">Anggota</option>
                            <option value="admin">Admin</option>
                            <option value="superadmin">Superadmin</option>
                        </select>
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

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, easing: 'ease-in-out', once: true });
</script>
@endsection
