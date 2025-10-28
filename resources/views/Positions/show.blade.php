@extends('layouts.master')

@section('content')
<div class="max-w-lg mx-auto px-6 py-8">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Detail Jabatan</h2>

    <div class="bg-white shadow-md rounded-lg p-6 space-y-3">
        <p><span class="font-medium text-gray-700">ID:</span> {{ $position->id }}</p>
        <p><span class="font-medium text-gray-700">Nama Jabatan:</span> {{ $position->nama_jabatan }}</p>
        <p><span class="font-medium text-gray-700">Gaji Pokok:</span> Rp {{ number_format($position->gaji_pokok, 2, ',', '.') }}</p>
        <p><span class="font-medium text-gray-700">Dibuat:</span> {{ $position->created_at->format('d M Y H:i') }}</p>
        <p><span class="font-medium text-gray-700">Diperbarui:</span> {{ $position->updated_at->format('d M Y H:i') }}</p>
    </div>

    <div class="mt-6 flex justify-end">
        <a href="{{ route('positions.index') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-md">Kembali</a>
    </div>
</div>
@endsection
