<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    /**
     * Menampilkan daftar semua jabatan.
     */
    public function index()
    {
        $positions = Position::latest()->paginate(5);
        return view('Positions.index', compact('positions'));
    }

    /**
     * Menampilkan form untuk menambahkan jabatan baru.
     */
    public function create()
    {
        return view('Positions.create');
    }

    /**
     * Menyimpan data jabatan baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:100',
            'gaji_pokok'   => 'required|numeric|min:0',
        ]);

        Position::create([
            'nama_jabatan' => $request->nama_jabatan,
            'gaji_pokok'   => $request->gaji_pokok,
        ]);

        return redirect()->route('positions.index')
                         ->with('success', 'Data jabatan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail jabatan berdasarkan ID.
     */
    public function show(string $id)
    {
        $position = Position::findOrFail($id);
        return view('Positions.show', compact('position'));
    }

    /**
     * Menampilkan form edit untuk jabatan tertentu.
     */
    public function edit(string $id)
    {
        $position = Position::findOrFail($id);
        return view('Positions.edit', compact('position'));
    }

    /**
     * Memperbarui data jabatan yang ada.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:100',
            'gaji_pokok'   => 'required|numeric|min:0',
        ]);

        $position = Position::findOrFail($id);
        $position->update([
            'nama_jabatan' => $request->nama_jabatan,
            'gaji_pokok'   => $request->gaji_pokok,
        ]);

        return redirect()->route('positions.index')
                         ->with('success', 'Data jabatan berhasil diperbarui.');
    }

    /**
     * Menghapus data jabatan dari database.
     */
    public function destroy(string $id)
    {
        $position = Position::findOrFail($id);
        $position->delete();

        return redirect()->route('positions.index')
                         ->with('success', 'Data jabatan berhasil dihapus.');
    }
}
