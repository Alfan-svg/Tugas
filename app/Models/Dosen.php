<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';

    protected $primaryKey = 'KD_DOSEN';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'KD_DOSEN',
        'NAMA_DOSEN',
        'ALAMAT',
    ];
}
