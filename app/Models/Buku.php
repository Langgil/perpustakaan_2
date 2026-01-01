<?php

namespace App\Models;
use App\Models\Kategori;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{

    protected $table = 'bukus';
    protected $primaryKey ='id';
    protected $fillable = ['kategori_id','image', 'judul', 'penulis','penerbit', 'tahun', 'jumlah' ];

    public function kategori():BelongsTo {
        return $this->belongsTo(Kategori::class);

    }

    public function pinjam()
    {
        return $this->hasMany(Pinjam::class, 'buku_id');
    }
}
