<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'BukuID';
    protected $fillable = [
        'Judul', 'Penulis', 'Penerbit',
        'TahunTerbit', 'Sinopsis', 'Stok', 'Cover'
    ];

    public function kategoris()
    {
        return $this->belongsToMany(
            KategoriBuku::class,
            'kategoribuku_relasi',
            'BukuID',
            'KategoriID',
            'BukuID',
            'KategoriID'
        );
    }

    public function ulasanBuku()
{
    return $this->hasMany(\App\Models\UlasanBuku::class, 'BukuID', 'BukuID');
}

    public function peminjaman()
{
    return $this->hasMany(\App\Models\Peminjaman::class, 'BukuID', 'BukuID');
}
}