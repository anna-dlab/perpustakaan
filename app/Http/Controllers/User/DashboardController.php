<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::with('kategoris');

        if ($request->search) {
            $query->where('Judul', 'like', '%'.$request->search.'%')
                  ->orWhere('Penulis', 'like', '%'.$request->search.'%');
        }

        if ($request->kategori) {
            $query->whereHas('kategoris', function($q) use ($request) {
                $q->where('kategoribuku.KategoriID', $request->kategori);
            });
        }

        $buku = $query->latest()->paginate(100);
        $kategoris = KategoriBuku::all();

        return view('user.dashboard', compact('buku', 'kategoris'));
    }

    public function detail($bukuId)
{
    $buku = \App\Models\Buku::with(['kategoris', 'peminjaman', 'ulasanBuku.user'])->findOrFail($bukuId);
    $sudahPinjam = \App\Models\Peminjaman::where('UserID', Auth::guard('web')->user()->UserID)
        ->where('BukuID', $bukuId)
        ->whereIn('StatusPeminjaman', ['Menunggu', 'Dipinjam'])
        ->first();
    return view('user.buku.detail', compact('buku', 'sudahPinjam'));

    
}
}