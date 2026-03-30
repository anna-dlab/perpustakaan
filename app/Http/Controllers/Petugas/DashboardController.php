<?php
namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        return view('petugas.dashboard', [
            'menungguKonfirmasi'  => Peminjaman::where('StatusPeminjaman', 'Menunggu')->count(),
            'sedangDipinjam'      => Peminjaman::where('StatusPeminjaman', 'Dipinjam')->count(),
            'menungguPengembalian'=> Peminjaman::where('StatusPeminjaman', 'Menunggu Pengembalian')->count(),
            'peminjamanTerbaru'   => Peminjaman::with(['user', 'buku'])->latest()->take(5)->get(),
        ]);
    }
}