<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriBuku;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = KategoriBuku::latest()->paginate(10);
        return view('admin.kategori.index', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'NamaKategori' => 'required|unique:kategoribuku,NamaKategori',
        ]);

        KategoriBuku::create(['NamaKategori' => $request->NamaKategori]);
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'NamaKategori' => 'required|unique:kategoribuku,NamaKategori,'.$id.',KategoriID',
        ]);

        KategoriBuku::findOrFail($id)->update(['NamaKategori' => $request->NamaKategori]);
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy($id)
    {
        KategoriBuku::findOrFail($id)->delete();
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus!');
    }
}