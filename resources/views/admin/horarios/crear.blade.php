<x-admin-layout title="Crear horario">

    <div class="adm-card" style="max-width:500px;">
        <div class="adm-card-header">
            <p style="color:#f1f5f9;font-weight:700;font-size:.95rem;margin:0;">Nuevo horario</p>
            <a href="{{ route('admin-horarios', ['id' => $equipo_id ?? 0]) }}" class="adm-btn secondary">← Volver</a>
        </div>
        <div style="padding:1.75rem;">
            <form action="{{ route('crearHorarioStore') }}" method="POST">
                @csrf
                <input type="hidden" name="equipo_id" value="{{ $equipo_id ?? '' }}">
                <div style="display:flex;flex-direction:column;gap:1.25rem;">
                    <div class="adm-form-group">
                        <label class="adm-label">Día <span style="color:#f97316">*</span></label>
                        <select class="adm-form-input" name="dia" required style="appearance:none;">
                            <option disabled selected>Selecciona día</option>
                            @foreach(['Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'] as $d)
                            <option value="{{ $d }}">{{ $d }}</option>
                            @endforeach
                        </select>
                        @error('dia') <span class="adm-form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="adm-form-group">
                        <label class="adm-label">Hora entrada <span style="color:#f97316">*</span></label>
                        <input class="adm-form-input" type="time" name="hora_entrada" required>
                    </div>
                    <div class="adm-form-group">
                        <label class="adm-label">Hora salida <span style="color:#f97316">*</span></label>
                        <input class="adm-form-input" type="time" name="hora_salida" required>
                    </div>
                </div>
                <div style="margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid #1e293b;display:flex;justify-content:flex-end;">
                    <button type="submit" class="adm-btn">Guardar horario</button>
                </div>
            </form>
        </div>
    </div>

</x-admin-layout>