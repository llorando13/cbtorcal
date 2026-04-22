<x-admin-layout title="Crear partido">

    <div class="adm-card" style="max-width:700px;">
        <div class="adm-card-header">
            <p style="color:#f1f5f9;font-weight:700;font-size:.95rem;margin:0;">Nuevo partido</p>
            <a href="{{ route('admin-partidos') }}" class="adm-btn secondary">← Volver</a>
        </div>
        <div style="padding:1.75rem;">
            <form action="{{ route('crearPartidoStore') }}" method="POST">
                @csrf
                <div class="adm-form-grid">
                    <div class="adm-form-group">
                        <label class="adm-label">Fecha <span style="color:#f97316">*</span></label>
                        <input class="adm-form-input" type="date" name="date" value="{{ old('date') }}" required>
                        @error('date') <span class="adm-form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="adm-form-group">
                        <label class="adm-label">Hora inicio</label>
                        <input class="adm-form-input" type="time" name="hora_llegada" value="{{ old('hora_llegada') }}">
                    </div>
                    <div class="adm-form-group">
                        <label class="adm-label">Equipación</label>
                        <input class="adm-form-input" type="text" name="equipacion" value="{{ old('equipacion') }}" placeholder="Color de equipación">
                    </div>
                    <div class="adm-form-group"></div>
                    <div class="adm-form-group">
                        <label class="adm-label">Equipo local</label>
                        <select class="adm-form-input" name="eq_local" style="appearance:none;">
                            <option disabled selected>Selecciona equipo</option>
                            @foreach($equipos as $e)
                            <option value="{{ $e->id }}">{{ $e->nombre_equipo }} — {{ $e->categoria }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="adm-form-group">
                        <label class="adm-label">Equipo visitante</label>
                        <select class="adm-form-input" name="eq_vis" style="appearance:none;">
                            <option disabled selected>Selecciona equipo</option>
                            @foreach($equipos as $e)
                            <option value="{{ $e->id }}">{{ $e->nombre_equipo }} — {{ $e->categoria }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div style="margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid #1e293b;display:flex;justify-content:flex-end;">
                    <button type="submit" class="adm-btn">Crear partido</button>
                </div>
            </form>
        </div>
    </div>

</x-admin-layout>