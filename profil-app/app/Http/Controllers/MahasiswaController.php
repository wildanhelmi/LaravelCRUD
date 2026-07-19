<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mahasiswas = Mahasiswa::orderBy('nama')->get();
        return view('mahasiswas.index', compact('mahasiswas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mahasiswas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nim' => 'required|string|unique:mahasiswas,nim',
            'prodi' => 'required|string|max:100',
            'angkatan' => 'required|integer|min:2000|max:2030',
            'ipk' => 'required|numeric|min:0|max:4',
            'email' => 'nullable|email|max:100',
            'bio' => 'nullable|string|max:500',
        ]);

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswas.index')
            ->with('success', 'Mahasiswa berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Not used in this practical session, but kept for resource conformity
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswas.edit', compact('mahasiswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nim' => 'required|string|unique:mahasiswas,nim,' . $id,
            'prodi' => 'required|string|max:100',
            'angkatan' => 'required|integer|min:2000|max:2030',
            'ipk' => 'required|numeric|min:0|max:4',
            'email' => 'nullable|email|max:100',
            'bio' => 'nullable|string|max:500',
        ]);

        $mahasiswa->update($validated);

        return redirect()->route('mahasiswas.index')
            ->with('success', "Data {$mahasiswa->nama} berhasil diperbarui!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $nama = $mahasiswa->nama;
        $mahasiswa->delete();

        return redirect()->route('mahasiswas.index')
            ->with('success', "Data {$nama} berhasil dihapus.");
    }
}
