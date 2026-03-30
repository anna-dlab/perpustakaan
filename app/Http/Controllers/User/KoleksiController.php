<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\KoleksiPribadi;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KoleksiController extends Controller
{
    public function index()
    {
        $koleksi = KoleksiPribadi::with('buku.kategoris')
            ->where('UserID', Auth::guard('web')->user()->UserID)
            ->latest()
            ->paginate(9);

        return view('user.koleksi.index', compact('koleksi'));
    }

    public function store($bukuId)
    {
        $existing = KoleksiPribadi::where('UserID', Auth::guard('web')->user()->UserID)
            ->where('BukuID', $bukuId)
            ->first();

        if ($existing) {
            return back()->with('error', 'Buku sudah ada di koleksi!');
        }

        KoleksiPribadi::create([
            'UserID' => Auth::guard('web')->user()->UserID,
            'BukuID' => $bukuId,
        ]);

        return back()->with('success', 'Buku ditambahkan ke koleksi!');
    }

    public function destroy($bukuId)
    {
        KoleksiPribadi::where('UserID', Auth::guard('web')->user()->UserID)
            ->where('BukuID', $bukuId)
            ->delete();

        return back()->with('success', 'Buku dihapus dari koleksi!');
    }
}