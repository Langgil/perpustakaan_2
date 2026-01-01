<?php

namespace App\Http\Controllers;

use App\Models\Pinjam;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        // Ambil parameter search dari request
        $searchJudul = $request->input('judul');
        $searchPeminjam = $request->input('peminjam');

        // Query untuk Pinjam (Belum Dikembalikan)
        $pinjam = Pinjam::with(['buku', 'user'])
            ->where('status', 'pinjam')
            ->when($searchJudul, function($query, $searchJudul) {
                return $query->whereHas('buku', function($q) use ($searchJudul) {
                    $q->where('judul', 'like', "%{$searchJudul}%");
                });
            })
            ->when($searchPeminjam, function($query, $searchPeminjam) {
                return $query->whereHas('user', function($q) use ($searchPeminjam) {
                    $q->where('name', 'like', "%{$searchPeminjam}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Query untuk History (Riwayat Pengembalian)
        $history = Pengembalian::with(['pinjam.buku', 'pinjam.user'])
            ->when($searchJudul, function($query, $searchJudul) {
                return $query->whereHas('pinjam.buku', function($q) use ($searchJudul) {
                    $q->where('judul', 'like', "%{$searchJudul}%");
                });
            })
            ->when($searchPeminjam, function($query, $searchPeminjam) {
                return $query->whereHas('pinjam.user', function($q) use ($searchPeminjam) {
                    $q->where('name', 'like', "%{$searchPeminjam}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pengembalian.index', compact('pinjam', 'history'));
    }

    public function pilih($id)
    {
        $pinjam = Pinjam::with(['buku', 'user'])->findOrFail($id);
        $tglJatuhTempo = Carbon::parse($pinjam->tgl_kembali);
        $tglHariIni = Carbon::now();

        $selisihHari = $tglHariIni->diffInDays($tglJatuhTempo, false);
        $terlambat = $selisihHari < 0;
        $denda = $terlambat ? abs($selisihHari) * 1000 : 0;

        return view('pengembalian.proses', compact('pinjam', 'denda', 'terlambat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pinjam_id' => 'required|exists:pinjams,id',
            'tgl_kembali' => 'required|date',
        ]);

        $pinjam = Pinjam::findOrFail($request->pinjam_id);
        $tglJatuhTempo = Carbon::parse($pinjam->tgl_kembali);
        $tglKembali = Carbon::parse($request->tgl_kembali);
        $selisihHari = $tglKembali->diffInDays($tglJatuhTempo, false);
        $denda = $selisihHari < 0 ? abs($selisihHari) * 1000 : 0;

        Pengembalian::create([
            'pinjam_id' => $request->pinjam_id,
            'tgl_kembali' => $request->tgl_kembali,
            'denda' => $denda
        ]);

        $pinjam->update(['status' => 'kembali']);
        
        // Update stok buku (kembalikan +1)
        if ($pinjam->buku) {
            $pinjam->buku->increment('jumlah');
        }

        return redirect()->route('pengembalian.index')->with('success', 'Pengembalian berhasil dicatat!');
    }

    public function cetakRiwayat()
    {
        $history = Pengembalian::with(['pinjam.buku', 'pinjam.user'])->get();

        $pdf = new \FPDF();
        $pdf->AddPage();

        // Judul
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(0, 10, 'Riwayat Pengembalian Buku', 0, 1, 'C');
        $pdf->Ln(5);

        // Header tabel
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(10, 8, '#', 1);
        $pdf->Cell(50, 8, 'Judul Buku', 1);
        $pdf->Cell(40, 8, 'Peminjam', 1);
        $pdf->Cell(40, 8, 'Tgl Kembali', 1);
        $pdf->Cell(50, 8, 'Denda', 1);
        $pdf->Ln();

        // Isi tabel
        $pdf->SetFont('Arial', '', 10);

        if ($history->isEmpty()) {
            $pdf->Cell(190, 8, 'Belum ada pengembalian', 1, 1, 'C');
        } else {
            foreach ($history as $i => $h) {
                // Cek apakah pinjam dan buku masih ada
                $judulBuku = 'Buku Dihapus';
                if ($h->pinjam && $h->pinjam->buku) {
                    $judulBuku = substr($h->pinjam->buku->judul, 0, 30);
                }

                $namaPeminjam = '-';
                if ($h->pinjam && $h->pinjam->user) {
                    $namaPeminjam = $h->pinjam->user->name;
                }

                $pdf->Cell(10, 8, $i + 1, 1);
                $pdf->Cell(50, 8, $judulBuku, 1);
                $pdf->Cell(40, 8, $namaPeminjam, 1);
                $pdf->Cell(40, 8, Carbon::parse($h->tgl_kembali)->format('d M Y'), 1);
                $pdf->Cell(50, 8, 'Rp ' . number_format($h->denda, 0, ',', '.'), 1);
                $pdf->Ln();
            }
        }

        return response($pdf->Output('S'), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="riwayat-pengembalian.pdf"');
    }
}