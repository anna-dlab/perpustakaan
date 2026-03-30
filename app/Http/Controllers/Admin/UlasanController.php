<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UlasanBuku;

class UlasanController extends Controller
{
    public function index()
    {
        $ulasan = UlasanBuku::with(['user', 'buku'])
            ->latest()->paginate(10);
        return view('admin.ulasan.index', compact('ulasan'));
    }

    public function destroy($id)
    {
        UlasanBuku::findOrFail($id)->delete();
        return back()->with('success', 'Ulasan berhasil dihapus!');
    }
}