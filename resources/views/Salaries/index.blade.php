@extends('layouts.master')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-3">
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Daftar Karyawan</h1>

    <a href="{{ route('salaries.create') }}" 
       class="px-4 py-2 bg-gray-700 hover:bg-gray-800 text-white rounded-lg transition text-sm sm:text-base text-center whitespace-nowrap">
        + Tambah Gaji
    </a>
</div>

{{-- Form Pencarian --}}
<form action="{{ route('salaries.index') }}" method="GET" class="mb-6">
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
        <input 
            type="text" 
            name="search" 
            placeholder="Cari nama karyawan..."
            class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm sm:text-base"
            value="{{ request('search') }}"
        >
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition whitespace-nowrap text-sm sm:text-base">
            Cari
        </button>
    </div>
</form>

{{-- Desktop Table View (hidden on mobile) --}}
<div class="hidden sm:block bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-gray-800">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left border-b whitespace-nowrap">No</th>
                    <th class="px-4 py-3 text-left border-b whitespace-nowrap">Nama Karyawan</th>
                    <th class="px-4 py-3 text-center border-b whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $index => $employee)
                    <tr class="hover:bg-gray-50 transition border-b border-gray-200">
                        <td class="px-4 py-3">{{ $loop->iteration + ($employees->currentPage() - 1) * $employees->perPage() }}</td>
                        <td class="px-4 py-3 font-medium text-gray-800">{{ $employee->nama_lengkap }}</td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('salaries.show', $employee->id) }}" 
                               class="inline-block bg-blue-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-600 transition">
                                Lihat Gaji
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-8 text-gray-500">
                            Tidak ada data karyawan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Mobile Card View (visible only on mobile) --}}
<div class="sm:hidden space-y-3">
    @forelse ($employees as $index => $employee)
        <div class="bg-white rounded-lg shadow border border-gray-200 p-4">
            <div class="space-y-3">
                <div class="flex items-center gap-2">
                    <span class="bg-gray-100 text-gray-600 text-xs font-semibold px-2 py-1 rounded shrink-0">
                        #{{ $loop->iteration + ($employees->currentPage() - 1) * $employees->perPage() }}
                    </span>
                    <div class="flex items-center flex-1 min-w-0">
                        <i data-lucide="user" class="w-4 h-4 mr-2 text-gray-400 shrink-0"></i>
                        <h3 class="font-semibold text-gray-800 text-sm truncate">{{ $employee->nama_lengkap }}</h3>
                    </div>
                </div>

                <div class="pt-2 border-t border-gray-100">
                    <a href="{{ route('salaries.show', $employee->id) }}" 
                       class="flex items-center justify-center w-full px-4 py-2.5 bg-blue-500 text-white rounded-lg text-sm hover:bg-blue-600 transition">
                        <i data-lucide="wallet" class="w-4 h-4 mr-2"></i>
                        Lihat Gaji
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-lg shadow border border-gray-200 p-8 text-center">
            <i data-lucide="users-x" class="w-12 h-12 mx-auto text-gray-300 mb-3"></i>
            <p class="text-gray-500 text-sm">Tidak ada data karyawan.</p>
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