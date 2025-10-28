<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Salary extends Model
{
    use HasFactory;

    // Nama tabel (karena kamu pakai 'salaries_' bukan 'salaries')
    protected $table = 'salaries_';

    // Kolom yang dapat diisi
    protected $fillable = [
        'karyawan_id',
        'bulan',
        'gaji_pokok',
        'tunjangan',
        'potongan',
        'total_gaji',
    ];

    // Relasi ke tabel employees
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'karyawan_id');
    }
}
