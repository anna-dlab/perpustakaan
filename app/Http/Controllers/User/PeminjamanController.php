<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    // Form ajukan peminjaman
    public function create($bukuId)
    {
        $buku = Buku::findOrFail($bukuId);
        return view('user.peminjaman.create', compact('buku'));
    }

    // Simpan peminjaman
    public function store(Request $request)
    {
        $request->validate([
            'BukuID'             => 'required|exists:buku,BukuID',
            'TanggalPeminjaman'  => 'required|date|after_or_equal:today',
            'TanggalPengembalian'=> 'required|date|after:TanggalPeminjaman',
        ]);

        $buku = Buku::findOrFail($request->BukuID);

        if ($buku->Stok <= 0) {
            return back()->withErrors(['BukuID' => 'Stok buku habis!']);
        }

        $peminjaman = Peminjaman::create([
            'UserID'              => Auth::guard('web')->user()->UserID,
            'BukuID'              => $request->BukuID,
            'TanggalPeminjaman'   => $request->TanggalPeminjaman,
            'TanggalPengembalian' => $request->TanggalPengembalian,
            'StatusPeminjaman'    => 'Menunggu',
        ]);

        return redirect()->route('user.peminjaman.bukti', $peminjaman->PeminjamanID);
    }

    // Bukti peminjaman
    public function bukti($id)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])->findOrFail($id);
        return view('user.peminjaman.bukti', compact('peminjaman'));
    }

    // Riwayat peminjaman
    public function riwayat()
    {
        $peminjaman = Peminjaman::with('buku')
            ->where('UserID', Auth::guard('web')->user()->UserID)
            ->latest()
            ->paginate(10);
        return view('user.peminjaman.riwayat', compact('peminjaman'));
    }
}