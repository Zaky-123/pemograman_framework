<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    use HasFactory;

    // Nama tabel (opsional jika nama tabel jamak dari nama model)
    protected $table = 'positions';

    // Kolom yang bisa diisi (fillable)
    protected $fillable = [
        'nama_jabatan',
        'gaji_pokok',
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'position_id');
    }
}
