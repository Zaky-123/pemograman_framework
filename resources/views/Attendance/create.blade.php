@extends('layouts.master')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto bg-white shadow-xl rounded-2xl p-8">
        <h2 class="text-3xl font-bold text-blue-600 mb-6 text-center">
            Tambah Data Absensi
        </h2>

        <!-- Notifikasi sukses atau error -->
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md">
                <p class="font-semibold mb-2">Terdapat kesalahan input:</p>
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('attendance.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Pilih Karyawan -->
            <div>
                <label for="karyawan_id" class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Karyawan
                </label>
                <select name="karyawan_id" id="karyawan_id"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Pilih Karyawan --</option>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}" {{ old('karyawan_id') == $employee->id ? 'selected' : '' }}>
                            {{ $employee->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tanggal -->
            <div>
                <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">
                    Tanggal
                </label>
                <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal') }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Waktu Masuk -->
            <div>
                <label for="waktu_masuk" class="block text-sm font-medium text-gray-700 mb-1">
                    Waktu Masuk
                </label>
                <input type="time" name="waktu_masuk" id="waktu_masuk" value="{{ old('waktu_masuk') }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Waktu Keluar -->
            <div>
                <label for="waktu_keluar" class="block text-sm font-medium text-gray-700 mb-1">
                    Waktu Keluar
                </label>
                <input type="time" name="waktu_keluar" id="waktu_keluar" value="{{ old('waktu_keluar') }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Status Absensi -->
            <div>
                <label for="status_absensi" class="block text-sm font-medium text-gray-700 mb-1">
                    Status Absensi
                </label>
                <select name="status_absensi" id="status_absensi"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @foreach (['Hadir', 'Sakit', 'Izin', 'Alpha'] as $status)
                        <option value="{{ $status }}" {{ old('status_absensi') == $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                <a href="{{ route('attendance.index') }}"
                   class="inline-flex items-center text-gray-600 hover:text-blue-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali
                </a>

                <button type="submit"
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition font-semibold">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
