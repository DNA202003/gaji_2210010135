<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'karyawan';

    public $timestamps = false;

    protected $fillable = [
        'nik',
        'nama_lengkap',
        'handphone',
        'email',
        'tanggal_masuk',
        'pengguna_id',
    ];

    /**
     * Relasi ke jabatan_karyawan
     */
    public function jabatanKaryawans()
    {
        return $this->hasMany(JabatanKaryawan::class, 'karyawan_id');
    }
}

