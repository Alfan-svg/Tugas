<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    protected $table = 'prodi';

    protected $primaryKey = 'KD_PRODI';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'KD_PRODI',
        'NAMA_PRODI',
        'KD_DOSEN',
    ];
}
