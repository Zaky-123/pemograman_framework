@extends('layouts.master')

@section('content')
<div class="container mx-auto px-6 py-10">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Daftar Absensi Karyawan</h1>

        <a href="{{ route('attendance.create') }}"
           class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
            + Tambah Absensi
        </a>
    </div>

    {{-- Form Pencarian --}}
    <form action="{{ route('attendance.index') }}" method="GET" class="mb-6">
        <div class="flex items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari berdasarkan nama karyawan..."
                class="w-full md:w-1/3 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">

            <button type="submit"
                class="bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                Cari
            </button>
        </div>
    </form>

    {{-- Tabel Data --}}
    <div class="bg-white shadow-lg rounded-xl overflow-hidden">
        <table class="min-w-full border-collapse text-left">
            <thead class="bg-gray-100 text-gray-700 uppercase text-sm">
                <tr>
                    <th class="px-6 py-3 border-b">No</th>
                    <th class="px-6 py-3 border-b">Nama Karyawan</th>
                    <th class="px-6 py-3 border-b">Status Terakhir</th>
                    <th class="px-6 py-3 border-b">Tanggal Terakhir</th>
                    <th class="px-6 py-3 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $index => $employee)
                    @php
                        $latestAttendance = $employee->attendances->sortByDesc('tanggal')->first();
                    @endphp
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 border-b">
                            {{ $loop->iteration + ($employees->currentPage() - 1) * $employees->perPage() }}
                        </td>
                        <td class="px-6 py-4 border-b font-medium text-gray-800">
                            {{ $employee->nama_lengkap }}
                        </td>
                        <td class="px-6 py-4 border-b">
                            @if ($latestAttendance)
                                <span class="
                                    px-3 py-1 rounded-full text-sm font-semibold
                                    @if($latestAttendance->status_absensi === 'Hadir') bg-green-100 text-green-700
                                    @elseif($latestAttendance->status_absensi === 'Sakit') bg-yellow-100 text-yellow-700
                                    @elseif($latestAttendance->status_absensi === 'Izin') bg-blue-100 text-blue-700
                                    @else bg-red-100 text-red-700 @endif
                                ">
                                    {{ $latestAttendance->status_absensi }}
                                </span>
                            @else
                                <span class="text-gray-400 italic">Belum ada data</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 border-b text-gray-700">
                            {{ $latestAttendance ? \Carbon\Carbon::parse($latestAttendance->tanggal)->translatedFormat('d F Y') : '-' }}
                        </td>
                        <td class="px-6 py-4 border-b text-center">
                            @if ($latestAttendance)
                                <a href="{{ route('attendance.show', $latestAttendance->id) }}"
                                   class="bg-blue-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-blue-600 transition">
                                   Lihat Detail
                                </a>
                            @else
                                <a href="{{ route('attendance.create') }}"
                                   class="bg-gray-300 text-gray-700 px-3 py-1 rounded-lg text-sm hover:bg-gray-400 transition">
                                   Tambah Absensi
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">
                            Tidak ada data karyawan ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $employees->links() }}
    </div>
</div>
@endsection
