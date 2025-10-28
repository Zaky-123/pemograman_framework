@extends('layouts.master')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white shadow rounded-lg">
    <h1 class="text-2xl font-bold mb-4">Detail Gaji: {{ $employee->nama_lengkap }}</h1>

    @if($employee->salaries->isEmpty())
        <p class="text-gray-600">Belum ada data gaji untuk karyawan ini.</p>
    @else
        <table class="min-w-full border border-gray-200 mt-3">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="border px-4 py-2 text-left">Bulan</th>
                    <th class="border px-4 py-2 text-right">Gaji Pokok</th>
                    <th class="border px-4 py-2 text-right">Tunjangan</th>
                    <th class="border px-4 py-2 text-right">Potongan</th>
                    <th class="border px-4 py-2 text-right">Total Gaji</th>
                    <th class="border px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($employee->salaries as $salary)
                    <tr class="hover:bg-gray-50">
                        <td class="border px-4 py-2">{{ $salary->bulan }}</td>
                        <td class="border px-4 py-2 text-right">Rp {{ number_format($salary->gaji_pokok, 0, ',', '.') }}</td>
                        <td class="border px-4 py-2 text-right">Rp {{ number_format($salary->tunjangan, 0, ',', '.') }}</td>
                        <td class="border px-4 py-2 text-right">Rp {{ number_format($salary->potongan, 0, ',', '.') }}</td>
                        <td class="border px-4 py-2 text-right font-semibold">Rp {{ number_format($salary->total_gaji, 0, ',', '.') }}</td>
                        <td class="border px-4 py-2 text-center">
                            <a href="{{ route('salaries.edit', $salary->id) }}"
                               class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                                Edit
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="mt-6">
        <a href="{{ route('salaries.index') }}" class="text-gray-600 hover:underline">← Kembali ke Daftar</a>
    </div>
</div>
@endsection
