<?php

namespace App\Http\Controllers;

use App\Models\Pinjam;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PinjamController extends Controller
{
    public function index(Request $r)
    {
        // filter sederetan sesuai kebutuhan tampilan
        $pinjams = Pinjam::with(['buku', 'user'])
            ->when($r->search, fn($q, $v) =>
                $q->whereHas('user', fn($q) => $q->where('name', 'like', "%$v%"))
                  ->orWhereHas('buku', fn($q) => $q->where('judul', 'like', "%$v%")))
            ->latest()
            ->paginate(10);

        // data untuk dropdown & modal
        $anggotas = User::where('role', 'anggota')->get();
        $bukus    = Buku::where('jumlah', '>', 0)->get();

        return view('pinjam.index', compact('pinjams', 'anggotas', 'bukus'));
    }

    public function store(Request $request)
    {
        // Cek role user yang login
        $userRole = Auth::user()->role;
        
        if (!in_array($userRole, ['admin', 'superadmin'])) {
            return back()->with('error', 'Hanya admin dan super admin yang dapat meminjamkan buku.');
        }

        $request->validate([
            'buku_id' => 'required|array|min:1|max:3',
            'buku_id.*' => 'required|exists:bukus,id',
            'user_id' => 'required|exists:users,id',
            'tgl_pinjam' => 'required|date',
        ], [
            'buku_id.required' => 'Pilih minimal 1 buku.',
            'buku_id.max' => 'Maksimal hanya bisa meminjam 3 buku dalam satu transaksi.',
        ]);

        // Cek apakah user yang dipilih adalah anggota
        $anggota = User::findOrFail($request->user_id);
        if ($anggota->role !== 'anggota') {
            return back()->with('error', 'Hanya anggota yang dapat meminjam buku.');
        }

        // Validasi stok untuk setiap buku
        $bukuIds = $request->buku_id;
        foreach ($bukuIds as $bukuId) {
            $buku = Buku::findOrFail($bukuId);
            if ($buku->jumlah < 1) {
                return back()->with('error', 'Stok buku "' . $buku->judul . '" tidak tersedia.');
            }
        }

        // Hitung tanggal kembali (7 hari dari tanggal pinjam)
        $tglPinjam = \Carbon\Carbon::parse($request->tgl_pinjam);
        $tglKembali = $tglPinjam->copy()->addDays(7);

        DB::beginTransaction();
        try {
            // Simpan setiap peminjaman
            foreach ($bukuIds as $bukuId) {
                $buku = Buku::findOrFail($bukuId);
                
                // Kurangi stok
                $buku->decrement('jumlah', 1);

                // Simpan data peminjaman
                Pinjam::create([
                    'buku_id' => $buku->id,
                    'user_id' => $request->user_id,
                    'tgl_pinjam' => $request->tgl_pinjam,
                    'tgl_kembali' => $tglKembali,
                    'status' => 'pinjam',
                ]);
            }

            DB::commit();

            $jumlahBuku = count($bukuIds);
            return redirect()->route('pinjam.index')
                ->with('success', $jumlahBuku . ' buku berhasil dipinjam untuk ' . $anggota->name . '. Tanggal kembali: ' . $tglKembali->format('d-m-Y'));
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit(Pinjam $pinjam)
    {
        $userRole = Auth::user()->role;
        
        if (!in_array($userRole, ['admin', 'superadmin'])) {
            return back()->with('error', 'Hanya admin dan super admin yang dapat mengubah data peminjaman.');
        }

        if ($pinjam->status !== 'pinjam') {
            return back()->with('error', 'Tidak dapat mengubah data peminjaman yang sudah dikembalikan.');
        }

        $bukus = Buku::all(); // Semua buku untuk dropdown
        $anggotas = User::where('role', 'anggota')->get(); // Hanya anggota

        return view('pinjam.edit', compact('pinjam', 'bukus', 'anggotas')); // Mengembalikan view edit
    }

    public function update(Request $request, Pinjam $pinjam)
    {
        $userRole = Auth::user()->role;
        
        if (!in_array($userRole, ['admin', 'superadmin'])) {
            return back()->with('error', 'Hanya admin dan super admin yang dapat mengubah data peminjaman.');
        }

        if ($pinjam->status !== 'pinjam') {
            return back()->with('error', 'Tidak dapat mengubah data peminjaman yang sudah dikembalikan.');
        }

        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'user_id' => 'required|exists:users,id',
            'tgl_pinjam' => 'required|date',
        ]);

        $anggota = User::findOrFail($request->user_id);
        if ($anggota->role !== 'anggota') {
            return back()->with('error', 'Hanya anggota yang dapat meminjam buku.');
        }

        if ($pinjam->buku_id != $request->buku_id) {
            $bukuLama = Buku::findOrFail($pinjam->buku_id);
            $bukuBaru = Buku::findOrFail($request->buku_id);

            if ($bukuBaru->jumlah < 1) {
                return back()->with('error', 'Stok buku baru tidak tersedia.');
            }
            $bukuLama->increment('jumlah', 1);
            $bukuBaru->decrement('jumlah', 1);
        }

        $tglPinjam = \Carbon\Carbon::parse($request->tgl_pinjam);
        $tglKembali = $tglPinjam->copy()->addDays(7);

        $pinjam->update([
            'buku_id' => $request->buku_id,
            'user_id' => $request->user_id,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali' => $tglKembali,
        ]);

        return redirect()->route('pinjam.index')
            ->with('success', 'Data peminjaman berhasil diperbarui. Tanggal kembali: ' . $tglKembali->format('d-m-Y'));
    }

    public function destroy(Pinjam $pinjam)
    {
        $userRole = Auth::user()->role;
        
        if (!in_array($userRole, [ 'superadmin'])) {
            return back()->with('error', 'Hanya admin dan super admin yang dapat menghapus data peminjaman.');
        }

        if ($pinjam->status == 'pinjam') {
            $pinjam->buku->increment('jumlah', 1);
        }

        $pinjam->delete();

        return back()->with('success', 'Data peminjaman berhasil dihapus.');
    }

    
    public function riwayat()
        {
            $user = Auth::user();

            if (!$user) {
                return redirect()->route('login')->with('error', 'Silahkan login terlebih dahulu.');
            }

            $pinjams = $user->pinjam()
                ->with('buku')
                ->latest()
                ->paginate(10);

            // Ambil anggota (misal role = 'anggota')
            $anggotas = User::where('role', 'anggota')->get();

            // Ambil semua buku
            $bukus = \App\Models\Buku::all();

            return view('pinjam.riwayat', compact('pinjams', 'anggotas', 'bukus'));
        }
}