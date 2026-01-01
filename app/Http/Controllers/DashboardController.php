<?php

namespace App\Http\Controllers;
use App\Models\Buku;
use App\Models\User;
use App\Models\Pinjam;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
public function index()
{
    $totalUsers = User::count();
    $totalBuku  = Buku::count();
    $dipinjam   = Pinjam::where('status', 'pinjam')->count();
    $dikembalikan= Pinjam::where('status', 'kembali')->count();

    // data 7 hari terakhir
    $label7 = [];
    $data7  = [];
    for ($i = 6; $i >= 0; $i--) {
        $tgl = now()->subDays($i)->format('Y-m-d');
        $label7[] = \Carbon\Carbon::parse($tgl)->format('d/m');
        $data7[]  = Pinjam::whereDate('tgl_pinjam', $tgl)->count();
    }

    return view('dashboard.index', compact(
        'totalUsers', 'totalBuku', 'dipinjam', 'dikembalikan',
        'label7', 'data7'
    ));
}
}
