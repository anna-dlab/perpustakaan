<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
{
    return view('admin.dashboard', [
        'totalBuku'          => Buku::count(),
        'totalUser'          => User::count(),
        'sedangDipinjam'     => Peminjaman::where('StatusPeminjaman', 'Dipinjam')->count(),
        'menungguKonfirmasi' => Peminjaman::where('StatusPeminjaman', 'Menunggu')->count(),
        'peminjamanTerbaru'  => Peminjaman::with(['user', 'buku'])->latest()->take(10)->get(),
    ]);
}
}