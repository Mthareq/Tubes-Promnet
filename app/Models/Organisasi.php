<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Organisasi extends Model
{
    protected $table = 'organisasi';

    protected $fillable = [
        'mahasiswa_id',
        'nama_organisasi',
        'jabatan',
        'rincian_kontribusi',
        'periode',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }
    public function validasi(): MorphOne
    {
        return $this->morphOne(Validasi::class, 'validatable');
    }
}