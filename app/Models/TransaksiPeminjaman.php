<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiPeminjaman extends Model
{
    use HasFactory;

    protected $table = 'transaksi_peminjaman';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'peralatan_id',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'peralatan_id' => 'integer',
            'jumlah' => 'integer',
            'tanggal_pinjam' => 'date',
            'tanggal_kembali' => 'date',
        ];
    }

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // Relasi ke Peralatan
    public function peralatan()
    {
        return $this->belongsTo(Peralatan::class, 'peralatan_id', 'id');
    }
}
