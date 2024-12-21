<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OtmManoObra extends Model
{
    use HasFactory;
    protected $table = 'otm_mano_obra';
    protected $guarded = [];

    function empleado() : BelongsTo {
        return $this->belongsTo(Empleado::class, 'idPersonal');
    }
}
