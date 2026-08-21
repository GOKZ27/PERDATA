<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    public const STATUS = ['Hadir', 'Tugas Lapangan', 'Izin', 'Sakit'];

    /** Status yang mencatat jam masuk. */
    public const STATUS_BERJAM = ['Hadir', 'Tugas Lapangan'];

    protected $table = 'absensi';

    protected $fillable = [
        'karyawan_id',
        'tanggal',
        'jam',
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
            'nama' => $this->karyawan?->nama ?? '-',
            'tanggal' => $this->tanggal->toDateString(),
            'jam' => $this->jam ? substr($this->jam, 0, 5) : '-',
            'status' => $this->status,
        ];
    }
}
