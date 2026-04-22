<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'valor',
    ];

    public static function rules()
    {
        return [
            'valor' => 'required|numeric|min:0|max:10',
        ];
    }

    public function jugador(){
        return $this->belongsTo(Jugador::class);
    }
}
