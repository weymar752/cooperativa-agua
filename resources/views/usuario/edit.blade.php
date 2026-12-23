@extends('layouts.app')

@section('title', 'Editar usuario | Cooperativa de Agua')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">ADMINISTRACIÓN</p>
            <h1>Editar usuario</h1>
            <p class="page-description">Actualiza el perfil o el acceso de {{ $usuario->nombre }}.</p>
        </div>
    </section>

    <section class="form-card">
        <div class="form-card-heading">
            <span class="form-card-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 20h9"/>
                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                </svg>
            </span>
            <div>
                <h2>Datos de la cuenta</h2>
                <p>Deja la contraseña vacía si no deseas cambiarla.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('usuarios.update', $usuario) }}">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-field">
                    <label for="nombre">Nombre completo</label>
                    <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $usuario->nombre) }}" maxlength="255" required autofocus>
                    @error('nombre')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="correo">Correo electrónico</label>
                    <input id="correo" name="correo" type="email" value="{{ old('correo', $usuario->correo) }}" maxlength="255" autocomplete="email" required>
                    @error('correo')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="id_rol">Rol</label>
                    <select id="id_rol" name="id_rol" required>
                        @foreach ($roles as $rol)
                            <option value="{{ $rol->id_rol }}" @selected((string) old('id_rol', $usuario->id_rol) === (string) $rol->id_rol)>
                                {{ $rol->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_rol')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="estado">Estado de la cuenta</label>
                    <select id="estado" name="estado" required>
                        <option value="activo" @selected(old('estado', $usuario->estado) === 'activo')>Activo</option>
                        <option value="inactivo" @selected(old('estado', $usuario->estado) === 'inactivo')>Inactivo</option>
                    </select>
                    @error('estado')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="password">Nueva contraseña <span class="label-optional">Opcional</span></label>
                    <input id="password" name="password" type="password" minlength="8" autocomplete="new-password">
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="password_confirmation">Confirmar nueva contraseña</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password">
                </div>
            </div>

            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('usuarios.index') }}">Cancelar</a>
                <button class="button button-primary" type="submit">Guardar cambios</button>
            </div>
        </form>
    </section>
@endsection
