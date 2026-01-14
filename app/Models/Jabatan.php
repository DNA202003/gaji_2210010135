<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    use HasFactory;

    protected $table = 'jabatan';
    
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_jabatan',
        'gapok_jabatan',
        'tunjangan_jabatan',
        'uang_makan_perhari',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'gapok_jabatan' => 'double',
        'tunjangan_jabatan' => 'double',
        'uang_makan_perhari' => 'double',
    ];

    /**
     * Relasi ke jabatan_karyawan.
     */
    public function jabatanKaryawans()
    {
        return $this->hasMany(JabatanKaryawan::class, 'jabatan_id');
    }
}
