<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Karyawan extends Model
{
    public const STATUS = ['Aktif', 'Cuti', 'Keluar'];

    public const JABATAN_TEKNISI = ['Teknisi FO', 'Teknisi Jaringan', 'Field Officer'];

    protected $table = 'karyawan';

    protected $hidden = ['created_at', 'updated_at'];

    protected $fillable = [
        'nama',
        'nik',
        'jabatan',
        'hp',
        'status',
    ];

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    public function operasional(): HasMany
    {
        return $this->hasMany(Operasional::class);
    }
}
