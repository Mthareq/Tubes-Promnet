<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Validasi extends Model
{
    protected $table = 'validasi';

    protected $fillable = [
        'validatable_type',
        'validatable_id',
        'file_bukti',
        'status_dosen',
        'catatan_revisi',
        'poin',
    ];

    public function validatable(): MorphTo
    {
        return $this->morphTo();
    }
}