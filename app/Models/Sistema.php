<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sistema extends Model
{
    use HasFactory;
    protected $table = "sistema";
    protected $guarded = [];

    function servicio() : BelongsTo {
        return $this->belongsTo(Servicio::class, 'idServicio');
    }
}
