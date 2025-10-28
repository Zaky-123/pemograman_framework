<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lengkap',
        'email',
        'nomor_telepon',
        'tanggal_lahir',
        'alamat',
        'tanggal_masuk',
        'status',
        'department_id',
        'jabatan_id'
    ];

    /**
     * Relasi ke tabel departments
     * Seorang pegawai memiliki satu departemen.
     */
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    /**
     * Relasi ke tabel positions
     * Seorang pegawai memiliki satu jabatan.
     */
    public function position()
    {
        return $this->belongsTo(Position::class, 'jabatan_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'karyawan_id');
    }

    public function salaries()
    {
        return $this->hasMany(Salary::class, 'karyawan_id');
    }

    public function getGajiPokokAttribute()
    {
        return $this->position ? $this->position->gaji_pokok : 0;
    }
}
