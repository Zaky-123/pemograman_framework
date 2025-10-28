@extends('layouts.master')

@section('title', 'App Pegawai')
@section('page-title', 'App Pegawai')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 space-y-3 md:space-y-0">
    <h2 class="text-2xl font-bold text-gray-800">Daftar Pegawai</h2>

    <a href="{{ route('employees.create') }}"
       class="px-4 py-2 bg-gray-700 hover:bg-gray-800 text-white rounded-lg transition text-sm md:text-base">
       + Tambah Pegawai
    </a>
</div>

<div class="bg-white rounded-xl shadow border border-gray-200 p-4 sm:p-6 overflow-x-auto">
    <table class="min-w-full text-sm text-gray-800 border border-gray-100">
        <thead class="bg-gray-100 text-gray-900">
            <tr>
                <th class="py-3 px-4 text-left whitespace-nowrap">Nama Lengkap</th>
                <th class="py-3 px-4 text-left whitespace-nowrap">Nomor Telepon</th>
                <th class="py-3 px-4 text-left whitespace-nowrap">Departemen</th>
                <th class="py-3 px-4 text-left whitespace-nowrap">Jabatan</th>
                <th class="py-3 px-4 text-center whitespace-nowrap">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $employee)
                <tr class="border-b border-gray-300 hover:bg-gray-50 transition">
                    <td class="py-3 px-4">{{ $employee->nama_lengkap }}</td>
                    <td class="py-3 px-4">{{ $employee->nomor_telepon }}</td>
                    <td class="py-3 px-4">{{ $employee->department->nama_department ?? '-' }}</td>
                    <td class="py-3 px-4">{{ $employee->position->nama_jabatan ?? '-' }}</td>
                    <td class="py-3 px-4 text-center space-x-2">
                        <a href="{{ route('employees.show', $employee->id) }}" class="text-blue-500 hover:underline">Detail</a>
                        <a href="{{ route('employees.edit', $employee->id) }}" class="text-yellow-500 hover:underline">Edit</a>
                        <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="inline-block"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-gray-500">Belum ada data pegawai</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">
    {{ $employees->links() }}
</div>
@endsection
