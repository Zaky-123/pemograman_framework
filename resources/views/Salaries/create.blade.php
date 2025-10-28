@extends('layouts.master')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 shadow rounded-lg">
    <h1 class="text-2xl font-bold mb-6">Tambah Data Gaji</h1>

    <form action="{{ route('salaries.store') }}" method="POST" class="space-y-4" id="salaryForm">
        @csrf

        <div>
            <label class="block mb-1 font-medium">Nama Karyawan</label>
            <select name="karyawan_id" id="karyawanSelect" class="w-full border rounded-lg px-3 py-2" required>
                <option value="">-- Pilih Karyawan --</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" data-gaji="{{ $employee->position->gaji_pokok ?? 0 }}">
                        {{ $employee->nama_lengkap }} - {{ $employee->position->nama_jabatan ?? 'Tidak ada jabatan' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block mb-1 font-medium">Bulan</label>
            <input type="text" name="bulan" class="w-full border rounded-lg px-3 py-2" placeholder="Contoh: Januari" required>
        </div>


        <div>
            <label class="block mb-1 font-medium">Tunjangan</label>
            <input type="number" name="tunjangan" class="w-full border rounded-lg px-3 py-2" value="0">
        </div>

        <div>
            <label class="block mb-1 font-medium">Potongan</label>
            <input type="number" name="potongan" class="w-full border rounded-lg px-3 py-2" value="0">
        </div>

        <div class="flex justify-between items-center mt-6">
            <a href="{{ route('salaries.index') }}" class="text-gray-600 hover:underline">Kembali</a>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Simpan</button>
        </div>
    </form>
</div>

<script>
document.getElementById('karyawanSelect').addEventListener('change', function() {
    const gajiPokok = this.options[this.selectedIndex].getAttribute('data-gaji');
    document.getElementById('gajiPokok').value = 'Rp ' + new Intl.NumberFormat('id-ID').format(gajiPokok);
});
</script>
@endsection
