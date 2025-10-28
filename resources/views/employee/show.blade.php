<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pegawai</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white shadow-xl rounded-2xl w-full max-w-3xl p-8 border border-gray-200 animate-fadeIn">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Detail Pegawai</h1>

        {{-- Tabel Detail Pegawai --}}
        <table class="min-w-full border border-gray-300 rounded-lg overflow-hidden">
            <tbody class="divide-y divide-gray-200">
                <tr>
                    <th class="bg-gray-50 px-6 py-3 text-left text-sm font-semibold text-gray-700 w-1/3">Nama Lengkap</th>
                    <td class="px-6 py-3 text-gray-800">{{ $employee->nama_lengkap }}</td>
                </tr>
                <tr>
                    <th class="bg-gray-50 px-6 py-3 text-left text-sm font-semibold text-gray-700">Email</th>
                    <td class="px-6 py-3 text-gray-800">{{ $employee->email }}</td>
                </tr>
                <tr>
                    <th class="bg-gray-50 px-6 py-3 text-left text-sm font-semibold text-gray-700">Nomor Telepon</th>
                    <td class="px-6 py-3 text-gray-800">{{ $employee->nomor_telepon }}</td>
                </tr>
                <tr>
                    <th class="bg-gray-50 px-6 py-3 text-left text-sm font-semibold text-gray-700">Tanggal Lahir</th>
                    <td class="px-6 py-3 text-gray-800">
                        {{ \Carbon\Carbon::parse($employee->tanggal_lahir)->format('d M Y') }}
                    </td>
                </tr>
                <tr>
                    <th class="bg-gray-50 px-6 py-3 text-left text-sm font-semibold text-gray-700">Alamat</th>
                    <td class="px-6 py-3 text-gray-800">{{ $employee->alamat }}</td>
                </tr>
                <tr>
                    <th class="bg-gray-50 px-6 py-3 text-left text-sm font-semibold text-gray-700">Tanggal Masuk</th>
                    <td class="px-6 py-3 text-gray-800">
                        {{ \Carbon\Carbon::parse($employee->tanggal_masuk)->format('d M Y') }}
                    </td>
                </tr>
                <tr>
                    <th class="bg-gray-50 px-6 py-3 text-left text-sm font-semibold text-gray-700">Department</th>
                    <td class="px-6 py-3 text-gray-800">
                        {{ $employee->department->nama_department ?? '-' }}
                    </td>
                </tr>
                <tr>
                    <th class="bg-gray-50 px-6 py-3 text-left text-sm font-semibold text-gray-700">Jabatan</th>
                    <td class="px-6 py-3 text-gray-800">
                        {{ $employee->position->nama_jabatan ?? '-' }}
                    </td>
                </tr>
                <tr>
                    <th class="bg-gray-50 px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                    <td class="px-6 py-3">
                        <span id="statusBadge" class="px-3 py-1 text-sm font-semibold rounded-full">
                            {{ ucfirst($employee->status) }}
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>

        {{-- Tombol navigasi --}}
        <div class="flex justify-between mt-6">
            <button id="backBtn"
                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow transition-all duration-200">
                ← Kembali
            </button>
            <button id="editBtn"
                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow transition-all duration-200">
                ✏️ Edit Data
            </button>
        </div>
    </div>

    <script>
        // Efek animasi masuk
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelector('.animate-fadeIn').classList.add('opacity-100', 'translate-y-0');
        });

        // Badge status dinamis
        const status = "{{ strtolower($employee->status) }}";
        const badge = document.getElementById('statusBadge');
        if (status === 'aktif') {
            badge.classList.add('bg-green-100', 'text-green-700');
        } else {
            badge.classList.add('bg-red-100', 'text-red-700');
        }

        // Navigasi tombol
        document.getElementById('backBtn').addEventListener('click', () => window.history.back());
        document.getElementById('editBtn').addEventListener('click', () => {
            window.location.href = `/employees/{{ $employee->id }}/edit`;
        });
    </script>

    <style>
        /* Animasi halus */
        .animate-fadeIn {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease-in-out;
        }
        .animate-fadeIn.opacity-100 {
            opacity: 1;
            transform: translateY(0);
        }
    </style>

</body>
</html>
