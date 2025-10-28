<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    // Nama tabel (opsional jika sama dengan plural model name)
    protected $table = 'attendance';

    // Kolom yang boleh diisi (mass assignment)
    protected $fillable = [
        'karyawan_id',
        'tanggal',
        'waktu_masuk',
        'waktu_keluar',
        'status_absensi',
    ];

    /**
     * Relasi ke model Employee
     * Satu data attendance dimiliki oleh satu karyawan.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'karyawan_id');
    }

    /**
     * Format tanggal otomatis (opsional)
     * Jika kamu ingin memformat tanggal ke format Indonesia misalnya.
     */
    public function getFormattedDateAttribute()
    {
        return \Carbon\Carbon::parse($this->tanggal)->translatedFormat('d F Y');
    }

    /**
     * Hitung total jam kerja (opsional)
     * Jika waktu masuk & keluar diisi, bisa menampilkan durasi kerja.
     */
    public function getDurasiKerjaAttribute()
    {
        if ($this->waktu_masuk && $this->waktu_keluar) {
            $masuk = \Carbon\Carbon::parse($this->waktu_masuk);
            $keluar = \Carbon\Carbon::parse($this->waktu_keluar);
            return $keluar->diffInHours($masuk) . ' jam';
        }
        return '-';
    }
}
