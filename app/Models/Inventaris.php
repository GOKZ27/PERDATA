<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventaris extends Model
{
    public const KONDISI = ['Baik', 'Perlu Perbaikan', 'Rusak'];

    protected $table = 'inventaris';

    protected $hidden = ['created_at', 'updated_at'];

    protected $fillable = [
        'nama',
        'jumlah',
        'kondisi',
        'pj',
    ];

    protected $casts = [
        'jumlah' => 'integer',
    ];
}
