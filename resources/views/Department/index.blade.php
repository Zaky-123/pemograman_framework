@extends('layouts.master')

@section('title', 'App Pegawai')
@section('page-title', 'App Pegawai')

@section('content')

<div class="max-w-7xl mx-auto p-6"> <div class="flex justify-between items-center mb-6"> <h2 class="text-2xl font-bold text-gray-800">Daftar Departemen</h2> <a href="{{ route('departments.create') }}" class="px-4 py-2 bg-gray-700 hover:bg-gray-800 text-white rounded-lg transition"> + Tambah Departemen </a> </div>
{{-- Tabel Data --}}
<div class="overflow-x-auto">
    <table class="min-w-full border border-gray-300 rounded-lg bg-gray-50">
        <thead class="bg-gray-100 text-gray-900">
            <tr>
                <th class="py-3 px-4 text-left">Nama Departemen</th>
                <th class="py-3 px-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($departments as $department)
            <tr class="border-b border-gray-300 hover:bg-gray-100 transition">
                <td class="py-3 px-4">{{ $department->nama_department }}</td>
                <td class="py-3 px-4 text-center space-x-3">
                    <a href="{{ route('departments.show', $department->id) }}" 
                       class="text-blue-500 hover:underline">Detail</a>
                    <a href="{{ route('departments.edit', $department->id) }}" 
                       class="text-yellow-500 hover:underline">Edit</a>
                    <form action="{{ route('departments.destroy', $department->id) }}" 
                          method="POST" class="inline-block"
                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="2" class="text-center py-4 text-gray-500">
                    Belum ada data departemen
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
<div class="mt-5">
    {{ $departments->links() }}
</div>

</div> @endsection