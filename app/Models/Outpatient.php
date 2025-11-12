<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Outpatient extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'disease_id',
        'tanggal_kunjungan',
    ];

    // 🔹 Relasi ke pasien
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // 🔹 Relasi ke dokter
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    // 🔹 Relasi ke penyakit
    public function disease()
    {
        return $this->belongsTo(Disease::class);
    }
}
