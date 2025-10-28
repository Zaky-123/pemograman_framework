@extends('layouts.master')

@section('content')
<div class="mb-6">
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Detail Gaji: {{ $employee->nama_lengkap }}</h1>
</div>

@if($employee->salaries->isEmpty())
    <div class="bg-white rounded-lg shadow border border-gray-200 p-8 text-center">
        <i data-lucide="wallet-x" class="w-16 h-16 mx-auto text-gray-300 mb-3"></i>
        <p class="text-gray-600">Belum ada data gaji untuk karyawan ini.</p>
        <a href="{{ route('salaries.create') }}" 
           class="inline-block mt-4 px-4 py-2 bg-gray-700 hover:bg-gray-800 text-white rounded-lg transition text-sm">
            + Tambah Gaji
        </a>
    </div>
@else
    {{-- Desktop Table View (hidden on mobile) --}}
    <div class="hidden lg:block bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-gray-800">
                <thead class="bg-gray-100 text-gray-700 text-xs uppercase">
                    <tr>
                        <th class="border-b px-4 py-3 text-left whitespace-nowrap">Bulan</th>
                        <th class="border-b px-4 py-3 text-right whitespace-nowrap">Gaji Pokok</th>
                        <th class="border-b px-4 py-3 text-right whitespace-nowrap">Tunjangan</th>
                        <th class="border-b px-4 py-3 text-right whitespace-nowrap">Potongan</th>
                        <th class="border-b px-4 py-3 text-right whitespace-nowrap">Total Gaji</th>
                        <th class="border-b px-4 py-3 text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employee->salaries as $salary)
                        <tr class="hover:bg-gray-50 transition border-b border-gray-200">
                            <td class="px-4 py-3">{{ $salary->bulan }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($salary->gaji_pokok, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($salary->tunjangan, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($salary->potongan, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($salary->total_gaji, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('salaries.edit', $salary->id) }}"
                                   class="inline-block bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-yellow-600 transition">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Mobile Card View (visible only on mobile/tablet) --}}
    <div class="lg:hidden space-y-4">
        @foreach ($employee->salaries as $salary)
            <div class="bg-white rounded-lg shadow border border-gray-200 p-4">
                <div class="space-y-3">
                    {{-- Header with Month --}}
                    <div class="flex items-center justify-between pb-3 border-b border-gray-200">
                        <div class="flex items-center">
                            <i data-lucide="calendar" class="w-5 h-5 mr-2 text-gray-500"></i>
                            <h3 class="font-semibold text-gray-800 text-base">{{ $salary->bulan }}</h3>
                        </div>
                        <a href="{{ route('salaries.edit', $salary->id) }}"
                           class="bg-yellow-500 text-white px-3 py-1.5 rounded-lg text-xs hover:bg-yellow-600 transition">
                            Edit
                        </a>
                    </div>

                    {{-- Salary Details --}}
                    <div class="space-y-2 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Gaji Pokok:</span>
                            <span class="font-medium text-gray-800">Rp {{ number_format($salary->gaji_pokok, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Tunjangan:</span>
                            <span class="font-medium text-green-600">+ Rp {{ number_format($salary->tunjangan, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Potongan:</span>
                            <span class="font-medium text-red-600">- Rp {{ number_format($salary->potongan, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="flex items-center justify-between pt-2 border-t border-gray-200">
                            <span class="font-semibold text-gray-800">Total Gaji:</span>
                            <span class="font-bold text-blue-600 text-base">Rp {{ number_format($salary->total_gaji, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif

<div class="mt-6">
    <a href="{{ route('salaries.index') }}" 
       class="inline-flex items-center text-gray-600 hover:text-gray-800 transition text-sm sm:text-base">
        <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
        Kembali ke Daftar
    </a>
</div>

<script>
    // Reinitialize Lucide icons after content loads
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
@endsection