<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $table = 'departments'; // pastikan nama tabel benar
    protected $fillable = ['nama_department']; // nama kolom di tabel
}
