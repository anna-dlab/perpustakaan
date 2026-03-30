<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengembalianController extends Controller
{
    // Form ajukan pengembalian
    public function create($peminjamanId)
    {
        $peminjaman = Peminjaman::with('buku')
            ->where('UserID', Auth::guard('web')->user()->UserID)
            ->findOrFail($peminjamanId);

        return view('user.pengembalian.create', compact('peminjaman'));
    }

    // Simpan pengajuan pengembalian
    public function store(Request $request)
    {
        $request->validate([
            'PeminjamanID'   => 'required|exists:peminjaman,PeminjamanID',
            'TanggalKembali' => 'required|date',
        ]);

        // Cek apakah sudah ada pengajuan pengembalian
        $existing = Pengembalian::where('PeminjamanID', $request->PeminjamanID)->first();
        if ($existing) {
            return back()->with('error', 'Pengajuan pengembalian sudah pernah diajukan!');
        }

        Pengembalian::create([
            'PeminjamanID'   => $request->PeminjamanID,
            'TanggalKembali' => $request->TanggalKembali,
            'Denda'          => 0,
            'Keterangan'     => $request->Keterangan,
        ]);

        // Update status peminjaman jadi Menunggu Pengembalian
        Peminjaman::findOrFail($request->PeminjamanID)
            ->update(['StatusPeminjaman' => 'Menunggu Pengembalian']);

        return redirect()->route('user.peminjaman.riwayat')
            ->with('success', 'Pengajuan pengembalian berhasil dikirim!');
    }

    // Riwayat pengembalian user
    public function riwayat()
    {
        $pengembalian = Pengembalian::whereHas('peminjaman', function($q) {
                $q->where('UserID', Auth::guard('web')->user()->UserID);
            })
            ->with(['peminjaman.buku'])
            ->latest()
            ->paginate(10);

        return view('user.pengembalian.riwayat', compact('pengembalian'));
    }
}