<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SatConsulta extends Model
{
    protected $fillable = [
        'email',
        'nit_solicitante',
        'nits',
        'token',
        'respuesta',
        'status',
        'error_msg',
    ];

    protected $casts = [
        'nits'      => 'array',
        'respuesta' => 'array',
    ];
}
