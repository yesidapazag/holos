<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtmTipoMantenimiento extends Model
{
    use HasFactory;
    protected $table = 'otm_tipo_mantenimiento';

    protected $fillable = [
        'descripcion',
    ];
    public $timestamps = false;
}
