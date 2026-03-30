<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'PengembalianID';
    protected $fillable = ['PeminjamanID', 'TanggalKembali', 'Denda', 'Keterangan'];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'PeminjamanID', 'PeminjamanID');
    }
}