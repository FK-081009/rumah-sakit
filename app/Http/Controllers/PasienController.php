<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    // READ: Tampilkan data pasien
    public function index()
    {
        $data = Pasien::all();
        return view('pasien.index', compact('data'));
    }

    // CREATE: Tampilkan form tambah
    public function create()
    {
        return view('pasien.tambah');
    }

    // CREATE: Simpan data ke database
    public function store(Request $request)
    {
        Pasien::create([
            'no_rm' => $request->no_rm,
            'nama_pasien' => $request->nama_pasien,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil ditambahkan');
    }

    // UPDATE: Tampilkan form edit
    public function edit(string|int $id)
    {
        $data = Pasien::findOrFail($id);
        return view('pasien.edit', compact('data'));
    }

    // UPDATE: Simpan perubahan data
    public function update(Request $request, string|int $id)
    {
        $data = Pasien::findOrFail($id);
        $data->update([
            'no_rm' => $request->no_rm,
            'nama_pasien' => $request->nama_pasien,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil diubah');
    }

    // DELETE: Hapus data
    public function destroy(string|int $id)
    {
        $data = Pasien::findOrFail($id);
        $data->delete();

        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil dihapus');
    }
}
