<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'jenis_kelamin',
        'alamat',
        'no_telp',
    ];

    // 🔹 Relasi ke Rawat Jalan (Outpatient)
    public function outpatients()
    {
        return $this->hasMany(Outpatient::class);
    }

    // 🔹 Relasi ke Rawat Inap (Inpatient)
    public function inpatients()
    {
        return $this->hasMany(Inpatient::class);
    }
}
