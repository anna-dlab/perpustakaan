<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // Daftar semua peminjaman
    public function index()
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->latest()->paginate(10);
        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    // Terima peminjaman
    public function terima($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $buku = Buku::findOrFail($peminjaman->BukuID);

        if ($buku->Stok <= 0) {
            return back()->with('error', 'Stok buku habis!');
        }

        $peminjaman->update(['StatusPeminjaman' => 'Dipinjam']);
        $buku->decrement('Stok');

        return back()->with('success', 'Peminjaman berhasil diterima!');
    }

    // Tolak peminjaman
    public function tolak($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['StatusPeminjaman' => 'Ditolak']);

        return back()->with('success', 'Peminjaman berhasil ditolak!');
    }

    // Riwayat semua peminjaman
    public function riwayat()
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->whereIn('StatusPeminjaman', ['Dipinjam', 'Dikembalikan', 'Ditolak'])
            ->latest()->paginate(10);
        return view('admin.peminjaman.riwayat', compact('peminjaman'));
    }
}