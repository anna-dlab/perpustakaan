<?php
namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])->latest()->paginate(10);
        return view('petugas.peminjaman', compact('peminjaman'));
    }

    public function terima($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $buku = Buku::findOrFail($peminjaman->BukuID);
        if ($buku->Stok <= 0) return back()->with('error', 'Stok buku habis!');
        $peminjaman->update(['StatusPeminjaman' => 'Dipinjam']);
        $buku->decrement('Stok');
        return back()->with('success', 'Peminjaman diterima!');
    }

    public function tolak($id)
    {
        Peminjaman::findOrFail($id)->update(['StatusPeminjaman' => 'Ditolak']);
        return back()->with('success', 'Peminjaman ditolak!');
    }
}