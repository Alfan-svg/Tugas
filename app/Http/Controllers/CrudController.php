<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\Request;

class CrudController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::join('prodi', 'mahasiswa.KD_PRODI', '=', 'prodi.KD_PRODI')
            ->select('mahasiswa.*', 'prodi.NAMA_PRODI')
            ->orderBy('mahasiswa.nama')
            ->get();

        $prodi = Prodi::orderBy('KD_PRODI')->get();
        $dosen = Dosen::orderBy('KD_DOSEN')->get();

        return view('crud.index', compact('mahasiswa', 'prodi', 'dosen'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|string|max:20|unique:mahasiswa,nim',
            'nama' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'KD_PRODI' => 'required|string|exists:prodi,KD_PRODI',
        ]);

        Mahasiswa::create($validated);

        return redirect()->route('crud.index')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit(string $nim)
    {
        $mahasiswa = Mahasiswa::join('prodi', 'mahasiswa.KD_PRODI', '=', 'prodi.KD_PRODI')
            ->select('mahasiswa.*', 'prodi.NAMA_PRODI')
            ->orderBy('mahasiswa.nama')
            ->get();

        $prodi = Prodi::orderBy('KD_PRODI')->get();
        $dosen = Dosen::orderBy('KD_DOSEN')->get();
        $editingMahasiswa = Mahasiswa::findOrFail($nim);

        return view('crud.index', compact('mahasiswa', 'prodi', 'dosen', 'editingMahasiswa'));
    }

    public function update(Request $request, string $nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);

        $validated = $request->validate([
            'nim' => 'required|string|max:20|unique:mahasiswa,nim,' . $mahasiswa->nim . ',nim',
            'nama' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'KD_PRODI' => 'required|string|exists:prodi,KD_PRODI',
        ]);

        $mahasiswa->update($validated);

        return redirect()->route('crud.index')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(string $nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);
        $mahasiswa->delete();

        return redirect()->route('crud.index')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
