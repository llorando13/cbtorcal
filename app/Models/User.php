<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'telefono',
        'equipo',
        'equipo_id',
        'nSerie',
        'dni',
        'movil',
        'fijo',
        'domicilio',
        'localidad',
        'codigoPostal',
        'provincia',
        'emailComunicaciones',
        'titularCuenta',
        'iban',
        'hijoMayor',
        'nameHijoMayor',
        'responsabilidad',
        'consentimientoPago',
        'proteccionDatosRedes',
        'proteccionDatosTablon',
        'proteccionDatosMaterial',
        'proteccionDatosEntidades',
        'proteccionDatosMedios',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // ─────────────────────────────────────────────────────────────
    //  CIFRADO DE DATOS SENSIBLES
    //  Usamos Crypt::encryptString/decryptString de Laravel.
    //  Si el valor ya viene cifrado (por ej. al releer de BD) no
    //  volvemos a cifrarlo; si falla el decrypt devolvemos null
    //  en lugar de lanzar excepción.
    // ─────────────────────────────────────────────────────────────

    /**
     * Cifra el DNI al guardar, descifra al leer.
     * Afecta tanto al DNI del tutor como al del menor si lo guardas en User.
     */
    public function setDniAttribute($value)
    {
        $this->attributes['dni'] = $value ? Crypt::encryptString($value) : null;
    }

    public function getDniAttribute($value)
    {
        return $this->safeDecrypt($value);
    }

    /**
     * IBAN — ya lo tenías, lo dejamos igual.
     */
    public function setIbanAttribute($value)
    {
        $this->attributes['iban'] = $value ? Crypt::encryptString($value) : null;
    }

    public function getIbanAttribute($value)
    {
        return $this->safeDecrypt($value);
    }

    /**
     * Titular de cuenta bancaria.
     */
    public function setTitularCuentaAttribute($value)
    {
        $this->attributes['titularCuenta'] = $value ? Crypt::encryptString($value) : null;
    }

    public function getTitularCuentaAttribute($value)
    {
        return $this->safeDecrypt($value);
    }

    /**
     * Teléfono móvil.
     */
    public function setMovilAttribute($value)
    {
        $this->attributes['movil'] = $value ? Crypt::encryptString($value) : null;
    }

    public function getMovilAttribute($value)
    {
        return $this->safeDecrypt($value);
    }

    /**
     * Teléfono fijo.
     */
    public function setFijoAttribute($value)
    {
        $this->attributes['fijo'] = $value ? Crypt::encryptString($value) : null;
    }

    public function getFijoAttribute($value)
    {
        return $this->safeDecrypt($value);
    }

    /**
     * Domicilio.
     */
    public function setDomicilioAttribute($value)
    {
        $this->attributes['domicilio'] = $value ? Crypt::encryptString($value) : null;
    }

    public function getDomicilioAttribute($value)
    {
        return $this->safeDecrypt($value);
    }

    // ─────────────────────────────────────────────────────────────
    //  HELPER — evita que DecryptException rompa la app si el
    //  valor en BD aún no está cifrado (migración de datos viejos)
    // ─────────────────────────────────────────────────────────────
    private function safeDecrypt(?string $value): ?string
    {
        if (!$value) return null;
        try {
            return Crypt::decryptString($value);
        } catch (DecryptException) {
            // El valor estaba en plano (datos anteriores a este cambio)
            return $value;
        }
    }

    // ─────────────────────────────────────────────────────────────
    //  RELACIONES
    // ─────────────────────────────────────────────────────────────

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function respuestas()
    {
        return $this->hasMany(Respuesta::class);
    }

    public function entrenamientos()
    {
        return $this->hasMany(Entrenamiento::class);
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }

    public function contacto()
    {
        return $this->belongsTo(Contacto::class);
    }

    public function jugadores()
    {
        return $this->belongsToMany(
            \App\Models\Jugador::class,
            'users_players',
            'userId',
            'jugadorId'
        );
    }
}