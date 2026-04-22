<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class EquipoPolicy
{
    public function verVistas(User $user, $equipoId) {
        return $user->equipo_id == $equipoId;
    }
}
