<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WaSession extends Model
{
    protected $fillable = [
        'sender',
        'karyawan_id',
        'flow',
        'step',
        'payload',
        'last_activity_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'last_activity_at' => 'datetime',
    ];

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }
}
