@extends('layouts.master')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-3">
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Daftar Absensi Karyawan</h1>

    <a href="{{ route('attendance.create') }}"
       class="px-4 py-2 bg-gray-700 hover:bg-gray-800 text-white rounded-lg transition text-sm sm:text-base text-center whitespace-nowrap">
        + Tambah Absensi
    </a>
</div>

{{-- Form Pencarian --}}
<form action="{{ route('attendance.index') }}" method="GET" class="mb-6">
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari berdasarkan nama karyawan..."
            class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm sm:text-base">

        <button type="submit"
            class="bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition whitespace-nowrap">
            Cari
        </button>
    </div>
</form>

{{-- Desktop Table View (hidden on mobile) --}}
<div class="hidden md:block bg-white shadow-lg rounded-xl overflow-hidden">
    <table class="min-w-full text-sm text-gray-800">
        <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 border-b text-left">No</th>
                <th class="px-6 py-3 border-b text-left">Nama Karyawan</th>
                <th class="px-6 py-3 border-b text-left">Status Terakhir</th>
                <th class="px-6 py-3 border-b text-left">Tanggal Terakhir</th>
                <th class="px-6 py-3 border-b text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($employees as $index => $employee)
                @php
                    $latestAttendance = $employee->attendances->sortByDesc('tanggal')->first();
                @endphp
                <tr class="hover:bg-gray-50 transition border-b border-gray-200">
                    <td class="px-6 py-4">
                        {{ $loop->iteration + ($employees->currentPage() - 1) * $employees->perPage() }}
                    </td>
                    <td class="px-6 py-4 font-medium text-gray-800">
                        {{ $employee->nama_lengkap }}
                    </td>
                    <td class="px-6 py-4">
                        @if ($latestAttendance)
                            <span class="
                                px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap inline-block
                                @if($latestAttendance->status_absensi === 'Hadir') bg-green-100 text-green-700
                                @elseif($latestAttendance->status_absensi === 'Sakit') bg-yellow-100 text-yellow-700
                                @elseif($latestAttendance->status_absensi === 'Izin') bg-blue-100 text-blue-700
                                @else bg-red-100 text-red-700 @endif
                            ">
                                {{ $latestAttendance->status_absensi }}
                            </span>
                        @else
                            <span class="text-gray-400 italic text-sm">Belum ada data</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-700">
                        {{ $latestAttendance ? \Carbon\Carbon::parse($latestAttendance->tanggal)->translatedFormat('d F Y') : '-' }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if ($latestAttendance)
                            <a href="{{ route('attendance.show', $latestAttendance->id) }}"
                               class="inline-block bg-blue-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-blue-600 transition">
                               Lihat Detail
                            </a>
                        @else
                            <a href="{{ route('attendance.create') }}"
                               class="inline-block bg-gray-300 text-gray-700 px-3 py-1 rounded-lg text-sm hover:bg-gray-400 transition">
                               Tambah Absensi
                            </a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-8 text-gray-500">
                        Tidak ada data karyawan ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Mobile Card View (visible only on mobile) --}}
<div class="md:hidden space-y-4">
    @forelse ($employees as $index => $employee)
        @php
            $latestAttendance = $employee->attendances->sortByDesc('tanggal')->first();
        @endphp
        <div class="bg-white rounded-lg shadow border border-gray-200 p-4">
            <div class="space-y-3">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="bg-gray-100 text-gray-600 text-xs font-semibold px-2 py-1 rounded">
                                #{{ $loop->iteration + ($employees->currentPage() - 1) * $employees->perPage() }}
                            </span>
                        </div>
                        <h3 class="font-semibold text-gray-800 text-base">{{ $employee->nama_lengkap }}</h3>
                    </div>
                </div>
                
                <div class="space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Status:</span>
                        @if ($latestAttendance)
                            <span class="
                                px-3 py-1 rounded-full text-xs font-semibold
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
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Tanggal:</span>
                        <span class="text-gray-700 font-medium">
                            {{ $latestAttendance ? \Carbon\Carbon::parse($latestAttendance->tanggal)->translatedFormat('d M Y') : '-' }}
                        </span>
                    </div>
                </div>

                <div class="pt-2 border-t border-gray-100">
                    @if ($latestAttendance)
                        <a href="{{ route('attendance.show', $latestAttendance->id) }}"
                           class="block w-full text-center px-4 py-2 bg-blue-500 text-white rounded-lg text-sm hover:bg-blue-600 transition">
                           Lihat Detail
                        </a>
                    @else
                        <a href="{{ route('attendance.create') }}"
                           class="block w-full text-center px-4 py-2 bg-gray-300 text-gray-700 rounded-lg text-sm hover:bg-gray-400 transition">
                           Tambah Absensi
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-lg shadow border border-gray-200 p-8 text-center">
            <i data-lucide="calendar-x" class="w-12 h-12 mx-auto text-gray-300 mb-2"></i>
            <p class="text-gray-500">Tidak ada data karyawan ditemukan.</p>
        </div>
    @endforelse
</div>

{{-- Pagination --}}
<div class="mt-6">
    {{ $employees->links() }}
</div>

<script>
    // Reinitialize Lucide icons after content loads
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
@endsection