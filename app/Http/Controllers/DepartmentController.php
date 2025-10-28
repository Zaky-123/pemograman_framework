<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::latest()->paginate(5);
        return view('Department.index', compact('departments'));
    }

   public function create()
    {
        return view('Department.create');
    }

    public function store(Request $request)
    {
    // Validasi input
    $validatedData = $request->validate([
    'nama_department' => 'required|string|max:100|unique:departments,nama_department',
    ]);

    // Simpan data ke database
    Department::create($validatedData);

    // Redirect dengan pesan sukses
    return redirect()->route('departments.index')
                    ->with('success', 'Departemen berhasil ditambahkan.');


    }

    /**
     * Menampilkan detail department berdasarkan id
     */
    public function show(string $id)
    {
        $departments = Department::findOrFail($id);
        return view('Department.show', compact('departments'));
    }

    /**
     * Menampilkan form edit department
     */
    public function edit(string $id)
    {
        $departments = Department::findOrFail($id);
        return view('Department.edit', compact('departments'));
    }

    /**
     * Memperbarui data department
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_department' => 'required|string|max:100',
        ]);

        $departments = Department::findOrFail($id);
        $departments->update([
            'nama_department' => $request->nama_department,
        ]);

        return redirect()->route('departments.index')
                         ->with('success', 'Departemen berhasil diperbarui.');
    }

    /**
     * Menghapus data department
     */
    public function destroy(string $id)
    {
        $departments = Department::findOrFail($id);
        $departments->delete();

        return redirect()->route('departments.index')
                         ->with('success', 'Departemen berhasil dihapus.');
    }
}

