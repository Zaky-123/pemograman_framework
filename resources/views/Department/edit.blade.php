@extends('layouts.master')

@section('title', 'Edit Departemen')
@section('page-title', 'Edit Departemen')

@section('content')
<div class="max-w-2xl mx-auto mt-10 bg-white p-8 rounded-2xl shadow-lg">
    <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Edit Departemen</h1>

    {{-- Pesan error dari backend --}}
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Edit Department --}}
    <form id="editDepartmentForm" action="{{ route('departments.update', $departments->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        {{-- Input Nama Departemen --}}
        <div>
            <label for="nama_department" class="block text-gray-700 font-medium mb-2">
                Nama Departemen
            </label>
            <input 
                type="text" 
                id="nama_department" 
                name="nama_department" 
                value="{{ old('nama_department', $departments->nama_department) }}"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none transition"
                placeholder="Masukkan nama departemen..."
                required
            >
            <p id="errorText" class="text-sm text-red-500 mt-1 hidden">
                Nama departemen tidak boleh kosong.
            </p>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex justify-end space-x-3">
            <a href="{{ route('departments.index') }}" 
               class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition">
               Kembali
            </a>

            <button 
                type="submit" 
                id="updateBtn"
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition shadow-md">
                Perbarui
            </button>
        </div>
    </form>
</div>

{{-- JavaScript Validasi --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('nama_department');
        const errorText = document.getElementById('errorText');
        const updateBtn = document.getElementById('updateBtn');
        const form = document.getElementById('editDepartmentForm');

        // Validasi realtime
        input.addEventListener('input', () => {
            const value = input.value.trim();
            if (value === '') {
                input.classList.add('border-red-500', 'focus:ring-red-400');
                errorText.classList.remove('hidden');
                updateBtn.disabled = true;
                updateBtn.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                input.classList.remove('border-red-500', 'focus:ring-red-400');
                errorText.classList.add('hidden');
                updateBtn.disabled = false;
                updateBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        });

        // Validasi sebelum submit
        form.addEventListener('submit', (e) => {
            if (input.value.trim() === '') {
                e.preventDefault();
                input.classList.add('border-red-500', 'focus:ring-red-400');
                errorText.classList.remove('hidden');
            }
        });
    });
</script>
@endsection
