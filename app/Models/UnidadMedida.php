<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnidadMedida extends Model
{
    use HasFactory;
    protected $table = 'unidad_medida';
    protected $fillable = [
        'descripcion', 'abreviatura'
    ];
    public $timestamps = false;

    
    function nombreCompleto() : string {
        return '('.$this->attributes['abreviatura'].') '.$this->attributes['descripcion'];
    }
}
