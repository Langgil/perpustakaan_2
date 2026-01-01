<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Imports\BukuImport; // Tambahkan ini
use Maatwebsite\Excel\Facades\Excel; // Tambahkan ini
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
{
    $query = Buku::query()->with('kategori'); // ambil relasi kategori

    // Filter berdasarkan kategori
    if ($request->kategori_id) {
        $query->where('kategori_id', $request->kategori_id);
    }

    // Pencarian berdasarkan judul, penulis, penerbit
    if ($request->search) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('judul', 'like', "%$search%")
              ->orWhere('penulis', 'like', "%$search%")
              ->orWhere('penerbit', 'like', "%$search%");
        });
    }

    // Pagination
    $bukus = $query->orderBy('judul', 'asc')->paginate(10)->withQueryString();

    $kategori = Kategori::all();

    return view('buku.index', compact('bukus', 'kategori'));
}


    // public function create()
    // {
    //     $kategori = Kategori::all();
    //     return view('buku.create', compact('kategori'));
    // }

public function store(Request $request)
{
    $data = $request->validate([
        'kategori_id' => 'required|exists:kategoris,id', // Tambahkan ini
        'judul' => 'required',
        'penulis' => 'required',
        'penerbit' => 'required',
        'tahun' => 'required',
        'jumlah' => 'required|numeric',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('buku', 'public');
    }

    Buku::create($data);

    return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan');
}

 public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls,csv|max:2048'
    ], [
        'file.required' => 'File Excel wajib diupload',
        'file.mimes' => 'File harus berformat Excel (.xlsx, .xls, .csv)',
        'file.max' => 'Ukuran file maksimal 2MB'
    ]);

    try {
        $import = new BukuImport;
        Excel::import($import, $request->file('file'));

        $successCount = $import->getSuccessCount();
        $failedCount = $import->getFailedCount();
        $errors = $import->getErrors();

        // Jika semua data berhasil
        if ($failedCount == 0 && $successCount > 0) {
            return redirect()->route('buku.index')
                ->with('success', "✅ Berhasil import {$successCount} data buku!");
        }

        // Jika ada data yang gagal
        if ($failedCount > 0 && $successCount > 0) {
            $errorMessage = "⚠️ Import selesai dengan {$successCount} data berhasil dan {$failedCount} data gagal.<br><br>";
            $errorMessage .= "<strong>Detail error:</strong><ul class='mb-0'>";
            foreach ($errors as $error) {
                $errorMessage .= "<li>{$error}</li>";
            }
            $errorMessage .= "</ul>";
            
            return redirect()->route('buku.index')
                ->with('warning', $errorMessage);
        }

        // Jika semua data gagal
        if ($successCount == 0) {
            $errorMessage = "❌ Import gagal! Tidak ada data yang berhasil diimport.<br><br>";
            $errorMessage .= "<strong>Kemungkinan penyebab:</strong><ul class='mb-0'>";
            $errorMessage .= "<li>Format Excel tidak sesuai</li>";
            $errorMessage .= "<li>Nama kategori tidak ditemukan di database</li>";
            $errorMessage .= "<li>Data tidak lengkap</li>";
            $errorMessage .= "</ul><br>";
            
            if (!empty($errors)) {
                $errorMessage .= "<strong>Detail error:</strong><ul class='mb-0'>";
                foreach ($errors as $error) {
                    $errorMessage .= "<li>{$error}</li>";
                }
                $errorMessage .= "</ul>";
            }
            
            return redirect()->route('buku.index')
                ->with('error', $errorMessage);
        }

    } catch (\Exception $e) {
        return redirect()->route('buku.index')
            ->with('error', '❌ Terjadi kesalahan saat import. Pastikan format Excel sudah benar dan sesuai contoh.');
    }
}


    public function edit(Buku $buku)
    {               
        $kategori = Kategori::all();
        return view('buku.edit', compact('buku','kategori'));
    }

    public function show($id)
{
    $buku = Buku::with('kategori')->findOrFail($id);
    return response()->json($buku);
}

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'kategori_id' => 'required',
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required',
            'jumlah' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('image');

        // Upload image baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($buku->image && file_exists(storage_path('app/public/' . $buku->image))) {
                unlink(storage_path('app/public/' . $buku->image));
            }

            $data['image'] = $request->file('image')->store('buku', 'public');
        }

        $buku->update($data);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diupdate');
    }

    public function destroy(Buku $buku)
    {
        // Hapus gambar dari storage
        if ($buku->image && file_exists(storage_path('app/public/' . $buku->image))) {
            unlink(storage_path('app/public/' . $buku->image));
        }

        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus');
    }



public function katalog(Request $request)
{
    $query = Buku::with('kategori');
    $kategori = Kategori::all();

    // Filter berdasarkan kategori
    if ($request->filled('kategori_id')) {
        $query->where('kategori_id', $request->kategori_id);
    }

    // Pencarian
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('judul', 'like', '%' . $search . '%')
              ->orWhere('penulis', 'like', '%' . $search . '%')
              ->orWhere('penerbit', 'like', '%' . $search . '%');
        });
    }

    $bukus = $query->latest()->paginate(12)->withQueryString();
    return view('buku.katalog', compact('bukus', 'kategori'));
}
public function home(Request $request)
{
    $query = Buku::with('kategori');
    $kategoris = Kategori::all(); // Ubah dari $kategori menjadi $kategoris

    // Filter berdasarkan kategori
    if ($request->filled('kategori_id')) {
        $query->where('kategori_id', $request->kategori_id);
    }

    // Pencarian
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('judul', 'like', '%' . $search . '%')
              ->orWhere('penulis', 'like', '%' . $search . '%')
              ->orWhere('penerbit', 'like', '%' . $search . '%');
        });
    }

    $bukus = $query->latest()->paginate(12)->withQueryString();
    return view('home', compact('bukus', 'kategoris')); // Ubah di sini juga
}
}