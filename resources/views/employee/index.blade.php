@extends('layouts.master')

@section('title', 'App Pegawai')
@section('page-title', 'App Pegawai')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-3">
    <h2 class="text-xl sm:text-2xl font-bold text-gray-800">Daftar Pegawai</h2>

    <a href="{{ route('employees.create') }}"
       class="px-4 py-2 bg-gray-700 hover:bg-gray-800 text-white rounded-lg transition text-sm sm:text-base text-center whitespace-nowrap">
       + Tambah Pegawai
    </a>
</div>

<!-- Desktop Table View (hidden on mobile) -->
<div class="hidden md:block bg-white rounded-xl shadow border border-gray-200 overflow-x-auto">
    <table class="min-w-full text-sm text-gray-800">
        <thead class="bg-gray-100 text-gray-900">
            <tr>
                <th class="py-3 px-4 text-left whitespace-nowrap">Nama Lengkap</th>
                <th class="py-3 px-4 text-left whitespace-nowrap">Nomor Telepon</th>
                <th class="py-3 px-4 text-left whitespace-nowrap">Departemen</th>
                <th class="py-3 px-4 text-left whitespace-nowrap">Jabatan</th>
                <th class="py-3 px-4 text-center whitespace-nowrap">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $employee)
                <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                    <td class="py-3 px-4">{{ $employee->nama_lengkap }}</td>
                    <td class="py-3 px-4">{{ $employee->nomor_telepon }}</td>
                    <td class="py-3 px-4">{{ $employee->department->nama_department ?? '-' }}</td>
                    <td class="py-3 px-4">{{ $employee->position->nama_jabatan ?? '-' }}</td>
                    <td class="py-3 px-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('employees.show', $employee->id) }}" 
                               class="text-blue-500 hover:underline text-sm">Detail</a>
                            <a href="{{ route('employees.edit', $employee->id) }}" 
                               class="text-yellow-500 hover:underline text-sm">Edit</a>
                            <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="inline-block"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline text-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-8 text-gray-500">Belum ada data pegawai</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Mobile Card View (visible only on mobile) -->
<div class="md:hidden space-y-4">
    @forelse($employees as $employee)
        <div class="bg-white rounded-lg shadow border border-gray-200 p-4">
            <div class="space-y-2">
                <div class="flex items-start justify-between">
                    <h3 class="font-semibold text-gray-800 text-base">{{ $employee->nama_lengkap }}</h3>
                </div>
                
                <div class="text-sm text-gray-600 space-y-1">
                    <div class="flex items-center">
                        <i data-lucide="phone" class="w-4 h-4 mr-2 text-gray-400"></i>
                        <span>{{ $employee->nomor_telepon }}</span>
                    </div>
                    <div class="flex items-center">
                        <i data-lucide="building-2" class="w-4 h-4 mr-2 text-gray-400"></i>
                        <span>{{ $employee->department->nama_department ?? '-' }}</span>
                    </div>
                    <div class="flex items-center">
                        <i data-lucide="briefcase" class="w-4 h-4 mr-2 text-gray-400"></i>
                        <span>{{ $employee->position->nama_jabatan ?? '-' }}</span>
                    </div>
                </div>

                <div class="flex gap-2 pt-3 border-t border-gray-100">
                    <a href="{{ route('employees.show', $employee->id) }}" 
                       class="flex-1 text-center px-3 py-2 bg-blue-500 text-white rounded-md text-sm hover:bg-blue-600 transition">
                        Detail
                    </a>
                    <a href="{{ route('employees.edit', $employee->id) }}" 
                       class="flex-1 text-center px-3 py-2 bg-yellow-500 text-white rounded-md text-sm hover:bg-yellow-600 transition">
                        Edit
                    </a>
                    <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="flex-1"
                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full px-3 py-2 bg-red-500 text-white rounded-md text-sm hover:bg-red-600 transition">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-lg shadow border border-gray-200 p-8 text-center">
            <p class="text-gray-500">Belum ada data pegawai</p>
        </div>
    @endforelse
</div>

<div class="mt-5">
    {{ $employees->links() }}
</div>

<script>
    // Reinitialize Lucide icons after content loads
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
@endsection