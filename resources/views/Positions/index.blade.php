@extends('layouts.master')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-8">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Daftar Jabatan</h2>

    @if (session('success'))
        <div class="mb-4 p-4 text-green-800 bg-green-100 border border-green-300 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-between items-center mb-4">
        <a href="{{ route('positions.create') }}" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-md transition">+ Tambah Jabatan</a>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow-md">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-100 text-gray-700 uppercase text-sm">
                <tr>
                    <th class="px-4 py-2 border">No</th>
                    <th class="px-4 py-2 border">Nama Jabatan</th>
                    <th class="px-4 py-2 border">Gaji Pokok</th>
                    <th class="px-4 py-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-800">
                @forelse ($positions as $index => $position)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border text-center">{{ $positions->firstItem() + $index }}</td>
                        <td class="px-4 py-2 border">{{ $position->nama_jabatan }}</td>
                        <td class="px-4 py-2 border">Rp {{ number_format($position->gaji_pokok, 2, ',', '.') }}</td>
                        <td class="px-4 py-2 border text-center space-x-2">
                            <a href="{{ route('positions.show', $position->id) }}" class="  text-blue-500 px-3 py-1 rounded text-sm">Lihat</a>
                            <a href="{{ route('positions.edit', $position->id) }}" class=" text-yellow-500 px-3 py-1 rounded text-sm">Edit</a>
                            <form action="{{ route('positions.destroy', $position->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class=" text-red-500 px-3 py-1 rounded text-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-gray-500">Belum ada data jabatan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $positions->links() }}
    </div>
</div>
@endsection
