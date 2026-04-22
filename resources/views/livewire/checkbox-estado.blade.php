<div class="evaluacion-container">

    <h2>Entrenamiento General</h2>

    <!-- A. Tiempo útil -->
    <div class="bloque">
        <strong>A. Tiempo útil</strong>
        <div class="fila-flex">
            <div wire:click="cambiarEstado('tiempo_util_motor')"
                 class="checkbox-cuadro 
                    @if($form['tiempo_util_motor'] === 1) verde 
                    @elseif($form['tiempo_util_motor'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Tiempo útil motor</span>
        </div>
        <textarea wire:model="form.obs_tiempo_util" placeholder="Observaciones..."></textarea>
    </div>

    <!-- B. Trato con los jugadores -->
    <div class="bloque">
        <strong>B. Trato con los jugadores</strong>
        <div class="fila-flex">
            <div wire:click="cambiarEstado('trato_amigos')"
                 class="checkbox-cuadro 
                    @if($form['trato_amigos'] === 1) verde 
                    @elseif($form['trato_amigos'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Amigos</span>
        </div>

        <div class="fila-flex">
            <div wire:click="cambiarEstado('trato_respeto_normas')"
                 class="checkbox-cuadro 
                    @if($form['trato_respeto_normas'] === 1) verde 
                    @elseif($form['trato_respeto_normas'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Respeto con normas</span>
        </div>

        <div class="fila-flex">
            <div wire:click="cambiarEstado('trato_irrespetuoso')"
                 class="checkbox-cuadro 
                    @if($form['trato_irrespetuoso'] === 1) verde 
                    @elseif($form['trato_irrespetuoso'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Irrespetuoso (gritos...)</span>
        </div>

        <textarea wire:model="form.obs_trato_jugadores" placeholder="Observaciones..."></textarea>
    </div>

    <!-- C. Feedback -->
    <div class="bloque">
        <strong>C. Feedback</strong>
        <div class="fila-flex">
            <div wire:click="cambiarEstado('feedback_individual')"
                 class="checkbox-cuadro 
                    @if($form['feedback_individual'] === 1) verde 
                    @elseif($form['feedback_individual'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Individual</span>
        </div>

        <div class="fila-flex">
            <div wire:click="cambiarEstado('feedback_colectivo')"
                 class="checkbox-cuadro 
                    @if($form['feedback_colectivo'] === 1) verde 
                    @elseif($form['feedback_colectivo'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Colectivo</span>
        </div>

        <div class="fila-flex">
            <div wire:click="cambiarEstado('feedback_inmediato')"
                 class="checkbox-cuadro 
                    @if($form['feedback_inmediato'] === 1) verde 
                    @elseif($form['feedback_inmediato'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Inmediato</span>
        </div>

        <div class="fila-flex">
            <div wire:click="cambiarEstado('feedback_retardado')"
                 class="checkbox-cuadro 
                    @if($form['feedback_retardado'] === 1) verde 
                    @elseif($form['feedback_retardado'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Retardado</span>
        </div>

        <textarea wire:model="form.obs_feedback" placeholder="Observaciones..."></textarea>
    </div>

    <!-- D. Fases del entrenamiento -->
    <div class="bloque">
        <strong>D. Fases del entrenamiento</strong>
        <div class="fila-flex">
            <div wire:click="cambiarEstado('fase_calentamiento')"
                 class="checkbox-cuadro 
                    @if($form['fase_calentamiento'] === 1) verde 
                    @elseif($form['fase_calentamiento'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Calentamiento</span>
        </div>

        <div class="fila-flex">
            <div wire:click="cambiarEstado('fase_principal')"
                 class="checkbox-cuadro 
                    @if($form['fase_principal'] === 1) verde 
                    @elseif($form['fase_principal'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Fase principal</span>
        </div>

        <div class="fila-flex">
            <div wire:click="cambiarEstado('fase_vuelta_calma')"
                 class="checkbox-cuadro 
                    @if($form['fase_vuelta_calma'] === 1) verde 
                    @elseif($form['fase_vuelta_calma'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Vuelta a la calma</span>
        </div>

        <textarea wire:model="form.obs_fases_entrenamiento" placeholder="Observaciones..."></textarea>
    </div>

    <button wire:click="guardar" class="btn-guardar">Guardar evaluación</button>

    @if (session()->has('status'))
        <div class="mensaje-status">{{ session('status') }}</div>
    @endif
</div>
