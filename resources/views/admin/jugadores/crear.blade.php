<x-admin-layout title="Crear jugador">

    <div class="adm-card" style="max-width:700px;">
        <div class="adm-card-header">
            <p style="color:#f1f5f9;font-weight:700;font-size:.95rem;margin:0;">Nuevo jugador</p>
            <a href="{{ route('admin-jugadores') }}" class="adm-btn secondary">← Volver</a>
        </div>
        <div style="padding:1.75rem;">
            <form action="{{ route('crearJugadorStore') }}" method="POST">
                @csrf
                <div class="adm-form-grid">
                    <div class="adm-form-group">
                        <label class="adm-label">Nombre <span style="color:#f97316">*</span></label>
                        <input class="adm-form-input" type="text" name="nombre" value="{{ old('nombre') }}" placeholder="Nombre" autofocus>
                        @error('nombre') <span class="adm-form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="adm-form-group">
                        <label class="adm-label">Apellidos</label>
                        <input class="adm-form-input" type="text" name="apellidos" value="{{ old('apellidos') }}" placeholder="Apellidos">
                        @error('apellidos') <span class="adm-form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="adm-form-group">
                        <label class="adm-label">Dorsal</label>
                        <input class="adm-form-input" type="number" name="dorsal" value="{{ old('dorsal') }}" placeholder="Ej: 10">
                    </div>
                    <div class="adm-form-group">
                        <label class="adm-label">Equipo</label>
                        <select class="adm-form-input" name="equipo" style="appearance:none;">
                            <option disabled selected>Selecciona equipo</option>
                            @foreach($equipos as $equipo)
                            <option value="{{ $equipo->id }}">{{ $equipo->apodo }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div style="margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid #1e293b;display:flex;justify-content:flex-end;">
                    <button type="submit" class="adm-btn">Crear jugador</button>
                </div>
            </form>
        </div>
    </div>

</x-admin-layout>