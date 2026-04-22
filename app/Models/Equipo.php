<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    use HasFactory;

    protected $fillable = ['nombre_equipo', 'categoria'];


    public function documentos()
    {
        return $this->hasMany(Documento::class, 'equipo_id');
    }

}
