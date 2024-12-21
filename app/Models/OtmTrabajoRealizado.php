<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OtmTrabajoRealizado extends Model
{
    use HasFactory;
    protected $table = 'otm_trabajo_realizado';
    protected $guarded = [];

    
}
