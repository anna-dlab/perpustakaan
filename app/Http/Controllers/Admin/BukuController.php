<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\KategoriBukuRelasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::with('kategoris')->latest()->paginate(50);
        return view('admin.buku.index', compact('buku'));
    }

    public function create()
    {
        $kategori = KategoriBuku::all();
        return view('admin.buku.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Judul'      => 'required',
            'Penulis'    => 'required',
            'Penerbit'   => 'required',
            'TahunTerbit'=> 'required|integer',
            'Stok'       => 'required|integer|min:0',
            'Cover'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $coverPath = null;
        if ($request->hasFile('Cover')) {
            $coverPath = $request->file('Cover')->store('covers', 'public');
        }

        $buku = Buku::create([
            'Judul'       => $request->Judul,
            'Penulis'     => $request->Penulis,
            'Penerbit'    => $request->Penerbit,
            'TahunTerbit' => $request->TahunTerbit,
            'Sinopsis'    => $request->Sinopsis,
            'Stok'        => $request->Stok,
            'Cover'       => $coverPath,
        ]);

        // Simpan kategori
        if ($request->kategori) {
            foreach ($request->kategori as $kategoriId) {
                KategoriBukuRelasi::create([
                    'BukuID'    => $buku->BukuID,
                    'KategoriID'=> $kategoriId,
                ]);
            }
        }

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $buku = Buku::with('kategoris')->findOrFail($id);
        $kategori = KategoriBuku::all();
        $selectedKategori = $buku->kategoris->pluck('KategoriID')->toArray();
        return view('admin.buku.edit', compact('buku', 'kategori', 'selectedKategori'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'Judul'      => 'required',
            'Penulis'    => 'required',
            'Penerbit'   => 'required',
            'TahunTerbit'=> 'required|integer',
            'Stok'       => 'required|integer|min:0',
            'Cover'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $coverPath = $buku->Cover;
        if ($request->hasFile('Cover')) {
            if ($coverPath) Storage::disk('public')->delete($coverPath);
            $coverPath = $request->file('Cover')->store('covers', 'public');
        }

        $buku->update([
            'Judul'       => $request->Judul,
            'Penulis'     => $request->Penulis,
            'Penerbit'    => $request->Penerbit,
            'TahunTerbit' => $request->TahunTerbit,
            'Sinopsis'    => $request->Sinopsis,
            'Stok'        => $request->Stok,
            'Cover'       => $coverPath,
        ]);

        // Update kategori
        KategoriBukuRelasi::where('BukuID', $id)->delete();
        if ($request->kategori) {
            foreach ($request->kategori as $kategoriId) {
                KategoriBukuRelasi::create([
                    'BukuID'    => $buku->BukuID,
                    'KategoriID'=> $kategoriId,
                ]);
            }
        }

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil diupdate!');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        if ($buku->Cover) Storage::disk('public')->delete($buku->Cover);
        KategoriBukuRelasi::where('BukuID', $id)->delete();
        $buku->delete();
        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil dihapus!');
    }
}