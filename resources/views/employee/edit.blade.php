@extends('layouts.master')

@section('title', 'Edit Pegawai')
@section('page-title', 'Edit Data Pegawai')

@section('content')
<div class="max-w-2xl mx-auto">
    <form action="{{ route('employees.update', $employee->id) }}" method="POST" 
          class="bg-white p-6 rounded-xl shadow-md space-y-5">
        @csrf
        @method('PUT')

        {{-- Nama Lengkap --}}
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" 
                   value="{{ old('nama_lengkap', $employee->nama_lengkap) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2">
        </div>

        {{-- Email --}}
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Email</label>
            <input type="email" name="email" 
                   value="{{ old('email', $employee->email) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2">
        </div>

        {{-- Nomor Telepon --}}
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Nomor Telepon</label>
            <input type="text" name="nomor_telepon" 
                   value="{{ old('nomor_telepon', $employee->nomor_telepon) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2">
        </div>

        {{-- Tanggal Lahir --}}
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" 
                   value="{{ old('tanggal_lahir', $employee->tanggal_lahir) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2">
        </div>

        {{-- Alamat --}}
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Alamat</label>
            <input type="text" name="alamat" 
                   value="{{ old('alamat', $employee->alamat) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2">
        </div>

        {{-- Tanggal Masuk --}}
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" 
                   value="{{ old('tanggal_masuk', $employee->tanggal_masuk) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2">
        </div>

        {{-- Department --}}
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Departemen</label>
            <select name="department_id" 
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2">
                <option value="">-- Pilih Departemen --</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" 
                        {{ old('department_id', $employee->department_id) == $dept->id ? 'selected' : '' }}>
                        {{ $dept->nama_department }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Jabatan --}}
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Jabatan</label>
            <select name="jabatan_id" 
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2">
                <option value="">-- Pilih Jabatan --</option>
                <option value="1" {{ old('jabatan_id', $employee->jabatan_id) == 1 ? 'selected' : '' }}>Manager</option>
                <option value="2" {{ old('jabatan_id', $employee->jabatan_id) == 2 ? 'selected' : '' }}>Staff</option>
            </select>
        </div>

        {{-- Status --}}
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Status</label>
            <select name="status" 
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2">
                <option value="aktif" {{ old('status', $employee->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ old('status', $employee->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>

        {{-- Tombol Aksi --}}
        <div class="pt-4 flex justify-end space-x-3">
            <a href="{{ route('employees.index') }}" 
               class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-700 rounded-lg transition">
                Batal
            </a>
            <button type="submit" 
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                Update
            </button>
        </div>
    </form>
</div>
@endsection
