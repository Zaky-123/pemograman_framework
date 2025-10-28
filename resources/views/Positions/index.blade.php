@extends('layouts.master')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-3">
    <h2 class="text-xl sm:text-2xl font-bold text-gray-800">Daftar Jabatan</h2>

    <a href="{{ route('positions.create') }}" 
       class="px-4 py-2 bg-gray-700 hover:bg-gray-800 text-white rounded-lg transition text-sm sm:text-base text-center whitespace-nowrap">
        + Tambah Jabatan
    </a>
</div>

@if (session('success'))
    <div class="mb-4 p-3 sm:p-4 text-sm sm:text-base text-green-800 bg-green-100 border border-green-300 rounded-lg">
        {{ session('success') }}
    </div>
@endif

{{-- Desktop Table View (hidden on mobile) --}}
<div class="hidden md:block bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-gray-800">
            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 border-b text-left whitespace-nowrap">No</th>
                    <th class="px-4 py-3 border-b text-left whitespace-nowrap">Nama Jabatan</th>
                    <th class="px-4 py-3 border-b text-left whitespace-nowrap">Gaji Pokok</th>
                    <th class="px-4 py-3 border-b text-center whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-800">
                @forelse ($positions as $index => $position)
                    <tr class="hover:bg-gray-50 transition border-b border-gray-200">
                        <td class="px-4 py-3 text-center">{{ $positions->firstItem() + $index }}</td>
                        <td class="px-4 py-3 font-medium">{{ $position->nama_jabatan }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($position->gaji_pokok, 2, ',', '.') }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('positions.show', $position->id) }}" 
                                   class="text-blue-500 hover:underline text-sm">Lihat</a>
                                <a href="{{ route('positions.edit', $position->id) }}" 
                                   class="text-yellow-500 hover:underline text-sm">Edit</a>
                                <form action="{{ route('positions.destroy', $position->id) }}" method="POST" class="inline-block" 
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
                        <td colspan="4" class="text-center py-8 text-gray-500">Belum ada data jabatan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Mobile Card View (visible only on mobile) --}}
<div class="md:hidden space-y-3">
    @forelse ($positions as $index => $position)
        <div class="bg-white rounded-lg shadow border border-gray-200 p-4">
            <div class="space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="bg-gray-100 text-gray-600 text-xs font-semibold px-2 py-1 rounded shrink-0">
                                #{{ $positions->firstItem() + $index }}
                            </span>
                        </div>
                        <div class="flex items-center mb-1">
                            <i data-lucide="briefcase" class="w-4 h-4 mr-2 text-gray-400 shrink-0"></i>
                            <h3 class="font-semibold text-gray-800 text-sm">{{ $position->nama_jabatan }}</h3>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500 text-xs">Gaji Pokok:</span>
                        <span class="text-gray-800 font-semibold text-sm">
                            Rp {{ number_format($position->gaji_pokok, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <div class="flex gap-2 pt-2 border-t border-gray-100">
                    <a href="{{ route('positions.show', $position->id) }}" 
                       class="flex-1 text-center px-3 py-2 bg-blue-500 text-white rounded-lg text-sm hover:bg-blue-600 transition">
                        Lihat
                    </a>
                    <a href="{{ route('positions.edit', $position->id) }}" 
                       class="flex-1 text-center px-3 py-2 bg-yellow-500 text-white rounded-lg text-sm hover:bg-yellow-600 transition">
                        Edit
                    </a>
                    <form action="{{ route('positions.destroy', $position->id) }}" method="POST" class="flex-1" 
                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full px-3 py-2 bg-red-500 text-white rounded-lg text-sm hover:bg-red-600 transition">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-lg shadow border border-gray-200 p-8 text-center">
            <i data-lucide="briefcase-x" class="w-12 h-12 mx-auto text-gray-300 mb-3"></i>
            <p class="text-gray-500 text-sm">Belum ada data jabatan.</p>
        </div>
    @endforelse
</div>

{{-- Pagination --}}
<div class="mt-6">
    {{ $positions->links() }}
</div>

<script>
    // Reinitialize Lucide icons after content loads
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
@endsection