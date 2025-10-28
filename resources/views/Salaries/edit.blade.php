@extends('layouts.master')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 shadow rounded-lg">
    <h1 class="text-2xl font-bold mb-6">Edit Data Gaji</h1>

    <form action="{{ route('salaries.update', $salary->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block mb-1 font-medium">Nama Karyawan</label>
            <select name="karyawan_id" id="karyawanSelect" class="w-full border rounded-lg px-3 py-2" required>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}"
                        data-gaji="{{ $employee->position->gaji_pokok ?? 0 }}"
                        {{ $salary->karyawan_id == $employee->id ? 'selected' : '' }}>
                        {{ $employee->nama_lengkap }} - {{ $employee->position->nama_jabatan ?? 'Tidak ada jabatan' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block mb-1 font-medium">Bulan</label>
            <input type="text" name="bulan" class="w-full border rounded-lg px-3 py-2"
                value="{{ $salary->bulan }}" required>
        </div>

        <div>
            <label class="block mb-1 font-medium">Gaji Pokok (Otomatis)</label>
            <input type="text" id="gajiPokok" class="w-full border rounded-lg px-3 py-2 bg-gray-100" readonly
                value="Rp {{ number_format($salary->employee->position->gaji_pokok ?? 0, 0, ',', '.') }}">
        </div>

        <div>
            <label class="block mb-1 font-medium">Tunjangan</label>
            <input type="number" name="tunjangan" class="w-full border rounded-lg px-3 py-2"
                value="{{ $salary->tunjangan }}">
        </div>

        <div>
            <label class="block mb-1 font-medium">Potongan</label>
            <input type="number" name="potongan" class="w-full border rounded-lg px-3 py-2"
                value="{{ $salary->potongan }}">
        </div>

        <div class="flex justify-between items-center mt-6">
            <a href="{{ route('salaries.index') }}" class="text-gray-600 hover:underline">Kembali</a>
            <button class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">Perbarui</button>
        </div>
    </form>
</div>

<script>
document.getElementById('karyawanSelect').addEventListener('change', function() {
    const gaji = this.options[this.selectedIndex].getAttribute('data-gaji');
    document.getElementById('gajiPokok').value = 'Rp ' + new Intl.NumberFormat('id-ID').format(gaji);
});
</script>
@endsection
