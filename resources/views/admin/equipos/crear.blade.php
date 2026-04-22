<x-admin-layout title="Crear equipo">

    <div class="adm-card" style="max-width:700px;">
        <div class="adm-card-header">
            <p style="color:#f1f5f9;font-weight:700;font-size:.95rem;margin:0;">Nuevo equipo</p>
            <a href="{{ route('admin-equipos') }}" class="adm-btn secondary">← Volver</a>
        </div>
        <div style="padding:1.75rem;">
            <form action="{{ route('crearEquipoStore') }}" method="POST">
                @csrf
                <div class="adm-form-grid">
                    <div class="adm-form-group">
                        <label class="adm-label">Nombre <span style="color:#f97316">*</span></label>
                        <input class="adm-form-input" type="text" name="nombre_equipo" required placeholder="Nombre del equipo">
                        @error('nombre_equipo') <span class="adm-form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="adm-form-group">
                        <label class="adm-label">Categoría <span style="color:#f97316">*</span></label>
                        <input class="adm-form-input" type="text" name="categoria" required placeholder="Ej: Infantil">
                        @error('categoria') <span class="adm-form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="adm-form-group full">
                        <label class="adm-label">Localización</label>
                        <textarea class="adm-form-input" name="localizacion" rows="3" placeholder="Dirección o ubicación del pabellón" style="resize:vertical;"></textarea>
                    </div>
                    <div class="adm-form-group">
                        <label class="adm-label">¿Es del CB Torcal?</label>
                        <select class="adm-form-input" name="tipo" required style="appearance:none;">
                            <option value="1">Sí</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                </div>
                <div style="margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid #1e293b;display:flex;justify-content:flex-end;">
                    <button type="submit" class="adm-btn">Crear equipo</button>
                </div>
            </form>
        </div>
    </div>

</x-admin-layout>