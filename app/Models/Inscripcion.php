<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    use HasFactory;
    
    public $timestamps = true;

    // Nombre de la tabla (porque por defecto Laravel buscaría "inscripcions")
    protected $table = 'inscripciones';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        // Datos del tutor
        'nombre_tutor',
        'email_tutor',
        'domicilio_tutor',
        'localidad_tutor',
        'codigoPostal_tutor',
        'provincia_tutor',
        'emailComunicaciones_tutor',
        'fijo_tutor',
        'movil_tutor',
        'dni_tutor',
        'responsabilidad',
        'proteccionDatosRedes',
        'proteccionDatosTablon',
        'proteccionDatosMaterial',
        'proteccionDatosEntidades',
        'proteccionDatosMedios',
        'consentimientoPago',
        'hijoMayor',
        'nameHijoMayor',
        'titularCuenta',
        'iban',
        'nSerie',

        // Datos del jugador
        'nombre_jugador',
        'apellidos_jugador',
        'dninino',
        'foto_jugador',
        'sexo_jugador',
        'fechaNacimiento_jugador',
        'centroProcedencia',
        'cdProcedencia',
        'tallaPantalon',
        'tallaCamiseta',
        'dorsal',
        'nameCamiseta',

        // Relaciones
        'user_id',
        'jugador_id',
    ];

    /**
     * Relación con el tutor (usuario)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación con el jugador
     */
    public function jugador()
    {
        return $this->belongsTo(Jugador::class);
    }
}
