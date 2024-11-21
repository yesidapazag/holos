<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtmModalidadAtencion extends Model
{
    use HasFactory;
    protected $table = 'otm_modalidad_atencion';

    protected $fillable = [
        'descripcion',
    ];
    public $timestamps = false;

    public function otmRegistros(){
        return $this->hasMany(Otm_registros::class,'idOtmModalidadAtencion');
    }
}
