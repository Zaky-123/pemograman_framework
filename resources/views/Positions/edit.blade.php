@extends('layouts.master')

@section('content')
<div class="max-w-xl mx-auto px-6 py-8">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Edit Jabatan</h2>

    <form action="{{ route('positions.update', $position->id) }}" method="POST" class="space-y-4 bg-white p-6 rounded-lg shadow-md">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-gray-700 mb-2 font-medium">Nama Jabatan</label>
            <input type="text" name="nama_jabatan" value="{{ old('nama_jabatan', $position->nama_jabatan) }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
            @error('nama_jabatan')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-gray-700 mb-2 font-medium">Gaji Pokok</label>
            <input type="number" step="0.01" name="gaji_pokok" value="{{ old('gaji_pokok', $position->gaji_pokok) }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
            @error('gaji_pokok')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-between">
            <a href="{{ route('positions.index') }}" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-md">Kembali</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">Perbarui</button>
        </div>
    </form>
</div>
@endsection
