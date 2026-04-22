<div class="evaluacion-container">

    <h2>Competición</h2>

    <!-- A. Medios tácticos colectivos básicos individuales -->
    <div class="bloque">
        <strong>A. Medios tácticos colectivos básicos individuales</strong>
        <h4>Trabajo técnico - táctico defensivo</h4>
        <div class="fila-flex">
            <div wire:click="cambiarEstado('tti_def')"
                 class="checkbox-cuadro 
                    @if($form['tti_def'] === 1) verde 
                    @elseif($form['tti_def'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Trabajo técnico-táctico individual</span>
        </div>

        <div class="fila-flex">
            <textarea wire:model="form.ttc_def" placeholder="Trabajo técnico-táctico colectivo defensivo..."></textarea>
        </div>

        <h4>Trabajo técnico - táctico de ataque</h4>
        <div class="fila-flex">
            <div wire:click="cambiarEstado('tti_atq')"
                 class="checkbox-cuadro 
                    @if($form['tti_atq'] === 1) verde 
                    @elseif($form['tti_atq'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Trabajo técnico-táctico individual</span>
        </div>

        <div class="fila-flex">
            <textarea wire:model="form.ttc_atq" placeholder="Trabajo técnico-táctico colectivo de ataque..."></textarea>
        </div>

        <textarea wire:model="form.obs_medios_tacticos_individuales" placeholder="Observaciones generales..."></textarea>
    </div>

    <!-- B. Medios tácticos colectivos complejos -->
    <div class="bloque">
        <strong>B. Medios tácticos colectivos complejos</strong>
        
        <h4>1. De defensa</h4>
        <div class="fila-flex">
            <div wire:click="cambiarEstado('defensa_individual')"
                 class="checkbox-cuadro 
                    @if($form['defensa_individual'] === 1) verde 
                    @elseif($form['defensa_individual'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Defensa individual</span>
        </div>

        <div class="fila-flex">
            <div wire:click="cambiarEstado('defensa_zonal')"
                 class="checkbox-cuadro 
                    @if($form['defensa_zonal'] === 1) verde 
                    @elseif($form['defensa_zonal'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Defensa zonal</span>
        </div>

        <div class="fila-flex">
            <div wire:click="cambiarEstado('defensa_mixta')"
                 class="checkbox-cuadro 
                    @if($form['defensa_mixta'] === 1) verde 
                    @elseif($form['defensa_mixta'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Defensa mixta</span>
        </div>

        <div class="fila-flex">
            <div wire:click="cambiarEstado('defensa_presionante')"
                 class="checkbox-cuadro 
                    @if($form['defensa_presionante'] === 1) verde 
                    @elseif($form['defensa_presionante'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Defensa presionante</span>
        </div>

        <h4>2. De ataque</h4>
        <div class="fila-flex">
            <div wire:click="cambiarEstado('contra_individual')"
                 class="checkbox-cuadro 
                    @if($form['contra_individual'] === 1) verde 
                    @elseif($form['contra_individual'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Contra individual</span>
        </div>

        <div class="fila-flex">
            <div wire:click="cambiarEstado('contra_zona')"
                 class="checkbox-cuadro 
                    @if($form['contra_zona'] === 1) verde 
                    @elseif($form['contra_zona'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Contra zona</span>
        </div>

        <div class="fila-flex">
            <div wire:click="cambiarEstado('contra_mixta')"
                 class="checkbox-cuadro 
                    @if($form['contra_mixta'] === 1) verde 
                    @elseif($form['contra_mixta'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Contra mixta</span>
        </div>

        <div class="fila-flex">
            <div wire:click="cambiarEstado('contra_presion')"
                 class="checkbox-cuadro 
                    @if($form['contra_presion'] === 1) verde 
                    @elseif($form['contra_presion'] === -1) rojo 
                    @else gris 
                    @endif">
            </div>
            <span>Contra presión</span>
        </div>

        <textarea wire:model="form.obs_medios_tacticos_complejos" placeholder="Observaciones generales..."></textarea>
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
