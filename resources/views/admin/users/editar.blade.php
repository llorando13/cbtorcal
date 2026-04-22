<x-admin-layout title="Editar usuario">

    <div class="adm-card" style="max-width:700px;">
        <div class="adm-card-header">
            <p style="color:#f1f5f9;font-weight:700;font-size:.95rem;margin:0;">Editar — <span style="color:#f97316;">{{ $user->name }}</span></p>
            <a href="{{ route('admin-users') }}" class="adm-btn secondary">← Volver</a>
        </div>
        <div style="padding:1.75rem;">
            <form action="{{ route('editarUsuarioStore') }}" method="POST">
                @csrf
                <input type="hidden" name="user_id" value="{{ $user->id }}">
                <div class="adm-form-grid">
                    <div class="adm-form-group">
                        <label class="adm-label">Nombre</label>
                        <input class="adm-form-input" type="text" name="nombre" value="{{ $user->name }}" placeholder="Nombre">
                        @error('nombre') <span class="adm-form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="adm-form-group">
                        <label class="adm-label">Email</label>
                        <input class="adm-form-input" type="email" name="email" value="{{ $user->email }}" placeholder="Email">
                        @error('email') <span class="adm-form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="adm-form-group">
                        <label class="adm-label">Email comunicaciones</label>
                        <input class="adm-form-input" type="email" name="emailComunicaciones" value="{{ $user->emailComunicaciones }}" placeholder="Email comunicaciones">
                    </div>
                    <div class="adm-form-group">
                        <label class="adm-label">Teléfono</label>
                        <input class="adm-form-input" type="tel" name="telefono" value="{{ $user->movil }}" placeholder="600 000 000">
                        @error('telefono') <span class="adm-form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="adm-form-group full">
                        <label class="adm-label">IBAN</label>
                        <input class="adm-form-input" type="text" name="iban" value="{{ $user->iban ?? '' }}" placeholder="ES76...">
                        @error('iban') <span class="adm-form-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div style="margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid #1e293b;display:flex;justify-content:flex-end;">
                    <button type="submit" class="adm-btn">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>

</x-admin-layout>