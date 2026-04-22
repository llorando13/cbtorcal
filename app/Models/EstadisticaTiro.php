<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadisticaTiro extends Model
{
    use HasFactory;
    public function inscripcion()
{
    return $this->belongsTo(InscripcionSb::class, 'inscripcion_id');
}
}
