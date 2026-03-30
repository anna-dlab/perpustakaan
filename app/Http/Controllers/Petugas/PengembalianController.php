<?php
namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\Buku;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalian = Pengembalian::with(['peminjaman.user', 'peminjaman.buku'])
            ->latest()->paginate(10);
        return view('petugas.pengembalian', compact('pengembalian'));
    }

    public function konfirmasi($id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        $peminjaman   = Peminjaman::findOrFail($pengembalian->PeminjamanID);
        $buku         = Buku::findOrFail($peminjaman->BukuID);

        $tglSeharusnya = \Carbon\Carbon::parse($peminjaman->TanggalPengembalian);
        $tglAktual     = \Carbon\Carbon::parse($pengembalian->TanggalKembali);
        $denda = 0;

        if ($tglAktual->gt($tglSeharusnya)) {
            $hari  = $tglAktual->diffInDays($tglSeharusnya);
            $denda = $hari * 1000;
            $pengembalian->update(['Denda' => $denda, 'Keterangan' => 'Terlambat '.$hari.' hari']);
        }

        $peminjaman->update(['StatusPeminjaman' => 'Dikembalikan']);
        $buku->increment('Stok');

        return back()->with('success', 'Pengembalian dikonfirmasi!' . ($denda > 0 ? ' Denda: Rp'.number_format($denda) : ''));
    }
}