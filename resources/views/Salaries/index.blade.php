@extends('layouts.master')

@section('content')
<div class="max-w-5xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Daftar Karyawan</h1>

    <div class="flex justify-between items-center mb-4">
        <form action="{{ route('salaries.index') }}" method="GET" class="flex space-x-2">
            <input 
                type="text" 
                name="search" 
                placeholder="Cari nama karyawan..."
                class="border rounded-lg px-3 py-2 w-64"
                value="{{ request('search') }}"
            >
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Cari</button>
        </form>

        <a href="{{ route('salaries.create') }}" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-green-700">
            + Tambah Gaji
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left border">No</th>
                    <th class="px-4 py-2 text-left border">Nama Karyawan</th>
                    <th class="px-4 py-2 text-center border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $index => $employee)
                    <tr class="hover:bg-gray-50">
                        <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="border px-4 py-2">{{ $employee->nama_lengkap }}</td>
                        <td class="border px-4 py-2 text-center">
                            <a href="{{ route('salaries.show', $employee->id) }}" class="text-blue-600 hover:underline">
                                Lihat Gaji
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-4">Tidak ada data karyawan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $employees->links() }}
    </div>
</div>
@endsection
