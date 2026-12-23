@extends('layouts.app')

@section('title', 'Registrar domicilio | Cooperativa de Agua')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">MEDIDORES</p>
            <h1>Registrar domicilio</h1>
            <p class="page-description">Registra el medidor y el límite mensual del domicilio. Las lecturas se agregarán después.</p>
        </div>
    </section>

    <section class="form-card">
        <div class="form-card-heading">
            <span class="form-card-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M3 10.5 12 3l9 7.5"/>
                    <path d="M5.5 9.5V21h13V9.5M9 21v-7h6v7"/>
                </svg>
            </span>
            <div>
                <h2>Datos del domicilio</h2>
                <p>Completa la información del medidor que se asociará a este domicilio.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('medidores.store') }}">
            @csrf
            <div class="form-grid">
                <div class="form-field">
                    <label for="codigo">Código del medidor</label>
                    <input
                        id="codigo"
                        name="codigo"
                        type="text"
                        value="{{ old('codigo') }}"
                        maxlength="255"
                        placeholder="Ej. MED-001"
                        required
                        autofocus
                    >
                    @error('codigo')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="estado">Estado</label>
                    <select id="estado" name="estado" required>
                        <option value="activo" @selected(old('estado', 'activo') === 'activo')>Activo</option>
                        <option value="inactivo" @selected(old('estado') === 'inactivo')>Inactivo</option>
                    </select>
                    @error('estado')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field form-field-wide">
                    <label for="domicilio">Domicilio</label>
                    <input
                        id="domicilio"
                        name="domicilio"
                        type="text"
                        value="{{ old('domicilio') }}"
                        maxlength="255"
                        placeholder="Barrio, calle, número de casa o referencia"
                        required
                    >
                    @error('domicilio')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field form-field-wide">
                    <label for="limite_m3">Límite mensual de consumo <span class="label-optional">Opcional</span></label>
                    <div class="input-suffix">
                        <input
                            id="limite_m3"
                            name="limite_m3"
                            type="number"
                            value="{{ old('limite_m3') }}"
                            min="0"
                            max="999999.99"
                            step="0.01"
                            placeholder="Deja vacío si no tiene límite"
                        >
                        <span>m³</span>
                    </div>
                    @error('limite_m3')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                    <p class="field-hint">El consumo y las alertas se gestionarán al registrar las lecturas.</p>
                </div>
            </div>

            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('medidores.index') }}">Cancelar</a>
                <button class="button button-primary" type="submit">Registrar domicilio</button>
            </div>
        </form>
    </section>
@endsection