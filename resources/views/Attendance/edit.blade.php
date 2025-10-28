@extends('layouts.master')

@section('content')
<div class="container mx-auto px-6 py-10">
    <div class="max-w-2xl mx-auto bg-white shadow-lg rounded-xl p-8 border border-gray-100">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">
            Edit Data Absensi
        </h1>

        {{-- Form Edit --}}
        <form action="{{ route('attendance.update', $attendance->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Pilih Karyawan --}}
            <div class="mb-4">
                <label for="karyawan_id" class="block text-gray-700 font-medium mb-2">Nama Karyawan</label>
                <select name="karyawan_id" id="karyawan_id"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2">
                    <option value="">-- Pilih Karyawan --</option>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}"
                            {{ old('karyawan_id', $attendance->karyawan_id) == $employee->id ? 'selected' : '' }}>
                            {{ $employee->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
                @error('karyawan_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal --}}
            <div class="mb-4">
                <label for="tanggal" class="block text-gray-700 font-medium mb-2">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal"
                    value="{{ old('tanggal', $attendance->tanggal) }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2">
                @error('tanggal')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Waktu Masuk --}}
            <div class="mb-4">
                <label for="waktu_masuk" class="block text-gray-700 font-medium mb-2">Waktu Masuk</label>
                <input type="time" name="waktu_masuk" id="waktu_masuk"
                    value="{{ old('waktu_masuk', $attendance->waktu_masuk) }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2">
                @error('waktu_masuk')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Waktu Keluar --}}
            <div class="mb-4">
                <label for="waktu_keluar" class="block text-gray-700 font-medium mb-2">Waktu Keluar</label>
                <input type="time" name="waktu_keluar" id="waktu_keluar"
                    value="{{ old('waktu_keluar', $attendance->waktu_keluar) }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2">
                @error('waktu_keluar')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status Absensi --}}
            <div class="mb-6">
                <label for="status_absensi" class="block text-gray-700 font-medium mb-2">Status Absensi</label>
                <select name="status_absensi" id="status_absensi"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2">
                    @foreach (['Hadir', 'Sakit', 'Izin', 'Alpha'] as $status)
                        <option value="{{ $status }}"
                            {{ old('status_absensi', $attendance->status_absensi) == $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
                @error('status_absensi')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex justify-between items-center">
                <a href="{{ route('attendance.index') }}"
                    class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                    ← Kembali
                </a>

                <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
