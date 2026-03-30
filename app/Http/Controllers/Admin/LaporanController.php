<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Buku;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->whereMonth('TanggalPeminjaman', $bulan)
            ->whereYear('TanggalPeminjaman', $tahun)
            ->latest()
            ->get();

        $totalPeminjaman   = $peminjaman->count();
        $totalDipinjam     = $peminjaman->whereIn('StatusPeminjaman', ['Dipinjam', 'Diterima'])->count();
        $totalDikembalikan = $peminjaman->whereIn('StatusPeminjaman', ['Dikembalikan', 'Selesai'])->count();

        $bukuPopuler = Buku::withCount('peminjaman')
            ->orderBy('peminjaman_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.laporan.index', compact(
            'peminjaman',
            'totalPeminjaman', 'totalDipinjam',
            'totalDikembalikan',
            'bukuPopuler',
            'bulan', 'tahun'
        ));
    }
}