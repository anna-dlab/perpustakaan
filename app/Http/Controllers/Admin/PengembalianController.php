<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalian = Pengembalian::with(['peminjaman.user', 'peminjaman.buku'])
            ->latest()
            ->paginate(10);

        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    public function konfirmasi(Request $request, $id)
   {
    $pengembalian = Pengembalian::findOrFail($id);
    $peminjaman   = Peminjaman::findOrFail($pengembalian->PeminjamanID);
    $buku         = Buku::findOrFail($peminjaman->BukuID);

    $pengembalian->update([
        'Denda'      => 0,
        'Keterangan' => $pengembalian->Keterangan ?? 'Tepat waktu',
    ]);

    $peminjaman->update(['StatusPeminjaman' => 'Dikembalikan']);
    $buku->increment('Stok');

    return back()->with('success', 'Pengembalian dikonfirmasi!');
    }
}