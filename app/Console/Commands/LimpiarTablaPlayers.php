<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Player;

class LimpiarTablaPlayers extends Command
{
    protected $signature = 'limpiar:players';

    protected $description = 'Borra los registros de la tabla players cada 10 minutos';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        // Lógica para borrar registros de la tabla players
        Player::truncate(); // Esto borra todos los registros de la tabla players
        $this->info('Se han borrado los registros de la tabla players.');
    }
}
