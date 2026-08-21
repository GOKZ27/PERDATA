<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Operasional extends Model
{
    public const JENIS = ['Pasang Baru', 'Troubleshooting', 'Maintenance'];

    public const STATUS = ['Belum Dikerjakan', 'Proses', 'Selesai'];

    protected $table = 'operasional';

    protected $fillable = [
        'karyawan_id',
        'jenis',
        'lokasi',
        'tanggal',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function toUi(): array
    {
        return [
            'id' => $this->id,
            'karyawan_id' => $this->karyawan_id,
            'teknisi' => $this->karyawan?->nama ?? '-',
            'jenis' => $this->jenis,
            'lokasi' => $this->lokasi,
            'tanggal' => $this->tanggal->toDateString(),
            'status' => $this->status,
        ];
    }
}
