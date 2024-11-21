<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtmEstadoEquipo extends Model
{
    use HasFactory;
    protected $table = 'otm_estado_equipo';

    protected $fillable = [
        'descripcion',
    ];
    public $timestamps = false;
}
