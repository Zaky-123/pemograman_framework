@extends('layouts.master')

@section('content')
<div class="container mx-auto px-6 py-10">
    <div class="max-w-2xl mx-auto bg-white shadow-lg rounded-xl p-8 border border-gray-100">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">
            Detail Absensi Karyawan
        </h1>

        {{-- Informasi Karyawan --}}
        <div class="space-y-4">
            <div>
                <h2 class="text-gray-500 text-sm">Nama Karyawan</h2>
                <p class="text-lg font-semibold text-gray-800">
                    {{ $attendance->employee->nama_lengkap ?? 'Tidak Diketahui' }}
                </p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <h2 class="text-gray-500 text-sm">Tanggal</h2>
                    <p class="text-gray-800 font-medium">
                        {{ \Carbon\Carbon::parse($attendance->tanggal)->translatedFormat('d F Y') }}
                    </p>
                </div>

                <div>
                    <h2 class="text-gray-500 text-sm">Status Absensi</h2>
                    <span class="
                        px-3 py-1 rounded-full text-sm font-semibold
                        @if($attendance->status_absensi === 'Hadir') bg-green-100 text-green-700
                        @elseif($attendance->status_absensi === 'Sakit') bg-yellow-100 text-yellow-700
                        @elseif($attendance->status_absensi === 'Izin') bg-blue-100 text-blue-700
                        @else bg-red-100 text-red-700 @endif
                    ">
                        {{ $attendance->status_absensi }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <h2 class="text-gray-500 text-sm">Waktu Masuk</h2>
                    <p class="text-gray-800 font-medium">
                        {{ $attendance->waktu_masuk ? $attendance->waktu_masuk : '-' }}
                    </p>
                </div>

                <div>
                    <h2 class="text-gray-500 text-sm">Waktu Keluar</h2>
                    <p class="text-gray-800 font-medium">
                        {{ $attendance->waktu_keluar ? $attendance->waktu_keluar : '-' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex justify-between mt-8">
            <a href="{{ route('attendance.index') }}"
               class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
               ← Kembali
            </a>

            <div class="space-x-2">
                <a href="{{ route('attendance.edit', $attendance->id) }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                   Edit
                </a>

                <form action="{{ route('attendance.destroy', $attendance->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition"
                        onclick="return confirm('Yakin ingin menghapus data ini?')">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
