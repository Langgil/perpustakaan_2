<?php

namespace App\Models;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pinjam extends Model
{
    protected $table = 'pinjams';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'user_id','buku_id', 'tgl_pinjam', 'tgl_kembali', 'status'];

    protected $casts = [
    'tgl_pinjam' => 'date',
    'tgl_kembali' => 'date',
];


    public function user():BelongsTo{
        return $this->belongsTo(User::class);
    }
    public function buku():BelongsTo{
        return $this->belongsTo(Buku::class);
    }
        public function anggota()
{
    return $this->belongsTo(User::class, 'user_id');
}

public function pengembalian()
{
    return $this->hasOne(Pengembalian::class, 'pinjam_id');
}

   

}
