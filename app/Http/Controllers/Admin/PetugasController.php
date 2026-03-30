<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    public function index()
    {
        $petugas = Petugas::latest()->paginate(10);
        return view('admin.petugas.index', compact('petugas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Username'    => 'required|unique:petugas,Username',
            'Password'    => 'required|min:6',
            'Email'       => 'required|email|unique:petugas,Email',
            'NamaLengkap' => 'required',
            'NoTelp'      => 'nullable',
        ]);

        Petugas::create([
            'Username'    => $request->Username,
            'Password'    => Hash::make($request->Password),
            'Email'       => $request->Email,
            'NamaLengkap' => $request->NamaLengkap,
            'NoTelp'      => $request->NoTelp,
        ]);

        return redirect()->route('admin.petugas.index')->with('success', 'Petugas berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        Petugas::findOrFail($id)->delete();
        return redirect()->route('admin.petugas.index')->with('success', 'Petugas berhasil dihapus!');
    }
}