@extends('layouts.app')

@section('content')
<style>
    .main-wrapper{
        background: url('/images/int.jpg') no-repeat center/cover fixed;
        padding: 2rem 0;
        min-height: 100vh;
    }
    
    /* Preview di samping */
    .preview-img{
        width: 100%;
        max-width: 260px;
        border-radius: 12px;
        border: 3px solid var(--secondary-30);
        box-shadow: 0 4px 15px rgba(0,0,0,.15);
    }
    .upload-label{
        display: inline-block;
        padding: .4rem 1rem;
        background: var(--accent-10);
        color: white;
        border-radius: 20px;
        cursor: pointer;
        font-size: .9rem;
        transition: .3s;
    }
    .upload-label:hover{ background: #6ab8e8; }
</style>

<div class="main-wrapper mt-5">
    <div class="container">

        <div class="row justify-content-center" data-aos="fade-down">
            <div class="col-lg-10">
                <div class="glass-card p-4">
                    <h4 class="fw-bold text-primary-custom mb-4"><i class="bi bi-pencil-square"></i> Edit Buku</h4>

                    <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')

                        <div class="row align-items-start g-4">
                            {{-- KIRI : Form --}}
                            <div class="col-md-7">
                                {{-- Kategori --}}
                                <div class="mb-3">
                                    <label class="form-label">Kategori</label>
                                    <select name="kategori_id" class="form-select" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($kategori as $k)
                                            <option value="{{ $k->id }}" {{ $buku->kategori_id == $k->id ? 'selected' : '' }}>
                                                {{ $k->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Judul --}}
                                <div class="mb-3">
                                    <label class="form-label">Judul</label>
                                    <input type="text" name="judul" class="form-control" value="{{ old('judul', $buku->judul) }}" required>
                                </div>

                                {{-- Penulis --}}
                                <div class="mb-3">
                                    <label class="form-label">Penulis</label>
                                    <input type="text" name="penulis" class="form-control" value="{{ old('penulis', $buku->penulis) }}" required>
                                </div>

                                {{-- Penerbit --}}
                                <div class="mb-3">
                                    <label class="form-label">Penerbit</label>
                                    <input type="text" name="penerbit" class="form-control" value="{{ old('penerbit', $buku->penerbit) }}" required>
                                </div>

                                {{-- Tahun & Jumlah (sebaris) --}}
                                <div class="row g-2">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Tahun</label>
                                        <input type="number" name="tahun" class="form-control" value="{{ old('tahun', $buku->tahun) }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Jumlah</label>
                                        <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', $buku->jumlah) }}" required>
                                    </div>
                                </div>
                            </div>

                            {{-- KANAN : Gambar + Preview --}}
                            <div class="col-md-5 text-center">
                                <label class="form-label">Cover Buku</label>
                                @if($buku->image)
                                    <div class="mb-3">
                                        <img src="{{ asset('storage/' . $buku->image) }}" class="preview-img" id="previewImg">
                                    </div>
                                @else
                                    <div class="mb-3 d-flex align-items-center justify-content-center bg-light rounded" style="height: 340px;">
                                        <i class="bi bi-book display-1" style="color: var(--secondary-30);"></i>
                                    </div>
                                @endif
                                <label for="imageInput" class="upload-label">
                                    <i class="bi bi-upload"></i> Ganti Gambar
                                </label>
                                <input id="imageInput" type="file" name="image" class="d-none" accept="image/*" onchange="previewImage(event)">
                                <small class="text-muted d-block mt-2">Kosongkan jika tidak ingin mengganti</small>
                            </div>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Scripts -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, easing: 'ease-in-out', once: true });

    function previewImage(e){
        const img=document.getElementById('previewImg');
        img.src=URL.createObjectURL(e.target.files[0]);
    }
</script>
@endsection