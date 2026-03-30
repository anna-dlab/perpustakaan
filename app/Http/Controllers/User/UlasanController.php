<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UlasanBuku;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    public function create($peminjamanId)
    {
        $peminjaman = Peminjaman::with('buku')
            ->where('UserID', Auth::guard('web')->user()->UserID)
            ->where('StatusPeminjaman', 'Dikembalikan')
            ->findOrFail($peminjamanId);

        // Cek apakah sudah pernah ulasan
        $sudahUlasan = UlasanBuku::where('UserID', Auth::guard('web')->user()->UserID)
            ->where('BukuID', $peminjaman->BukuID)
            ->first();

        if ($sudahUlasan) {
            return redirect()->route('user.pengembalian.riwayat')
                ->with('error', 'Kamu sudah memberikan ulasan untuk buku ini!');
        }

        return view('user.ulasan.create', compact('peminjaman'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'BukuID'  => 'required|exists:buku,BukuID',
            'Rating'  => 'required|integer|min:1|max:5',
            'Ulasan'  => 'required|min:10',
        ]);

        UlasanBuku::create([
            'UserID' => Auth::guard('web')->user()->UserID,
            'BukuID' => $request->BukuID,
            'Rating' => $request->Rating,
            'Ulasan' => $request->Ulasan,
        ]);

        return redirect()->route('user.pengembalian.riwayat')
            ->with('success', 'Ulasan berhasil dikirim! Terima kasih.');
    }
}