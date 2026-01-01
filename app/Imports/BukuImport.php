<?php

namespace App\Imports;

use App\Models\Buku;
use App\Models\Kategori;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\Importable;

class BukuImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use Importable, SkipsFailures;

    private $errors = [];
    private $successCount = 0;
    private $failedCount = 0;

    public function model(array $row)
    {
        // Cari kategori berdasarkan nama
        $kategori = Kategori::where('nama', $row['kategori'])->first();
        
        // Jika kategori tidak ditemukan, skip baris ini
        if (!$kategori) {
            $this->failedCount++;
            $this->errors[] = "Baris " . ($this->failedCount + $this->successCount) . ": Kategori '{$row['kategori']}' tidak ditemukan";
            return null;
        }

        // Validasi data wajib diisi
        if (empty($row['judul']) || empty($row['penulis']) || empty($row['penerbit']) || empty($row['tahun']) || empty($row['jumlah'])) {
            $this->failedCount++;
            $this->errors[] = "Baris " . ($this->failedCount + $this->successCount) . ": Data tidak lengkap";
            return null;
        }

        $this->successCount++;
        
        return new Buku([
            'kategori_id' => $kategori->id,
            'judul'       => $row['judul'],
            'penulis'     => $row['penulis'],
            'penerbit'    => $row['penerbit'],
            'tahun'       => $row['tahun'],
            'jumlah'      => $row['jumlah'],
        ]);
    }

    public function rules(): array
    {
        return [
            'kategori' => 'required',
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required',
            'jumlah' => 'required|numeric',
        ];
    }

    public function getErrors()
    {
        return $this->errors;
    }

    public function getSuccessCount()
    {
        return $this->successCount;
    }

    public function getFailedCount()
    {
        return $this->failedCount;
    }
}