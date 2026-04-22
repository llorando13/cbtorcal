<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    use HasFactory;

    public function user(){
        return $this->belongsTo(User::class);
    }


    public function equipo()
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }


    protected $fillable = ['nombre', 'documento', 'user_id', 'equipo_id'];

}
