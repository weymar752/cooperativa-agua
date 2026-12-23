@extends('layouts.app')

@section('title', 'Editar lectura | Cooperativa de Agua')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">LECTURAS</p>
            <h1>Editar lectura</h1>
            <p class="page-description">Actualiza el registro de {{ $lectura->medidor->codigo }} del {{ $lectura->fecha_lectura->format('d/m/Y') }}.</p>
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
                <h2>Datos de la lectura</h2>
                <p>El consumo y las alertas relacionadas se recalcularán al guardar.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('lecturas.update', $lectura) }}">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-field form-field-wide">
                    <label for="id_medidor">Domicilio / medidor</label>
                    <select id="id_medidor" name="id_medidor" required>
                        @foreach ($medidores as $medidor)
                            <option value="{{ $medidor->id_medidor }}" @selected((string) old('id_medidor', $lectura->id_medidor) === (string) $medidor->id_medidor)>
                                {{ $medidor->codigo }} — {{ $medidor->domicilio }}{{ $medidor->estado === 'inactivo' ? ' (inactivo)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_medidor')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="fecha_lectura">Fecha de lectura</label>
                    <input
                        id="fecha_lectura"
                        name="fecha_lectura"
                        type="date"
                        value="{{ old('fecha_lectura', $lectura->fecha_lectura->toDateString()) }}"
                        required
                    >
                    @error('fecha_lectura')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="valor_m3">Lectura del medidor</label>
                    <div class="input-suffix">
                        <input
                            id="valor_m3"
                            name="valor_m3"
                            type="number"
                            value="{{ old('valor_m3', $lectura->valor_m3) }}"
                            min="0"
                            max="999999.99"
                            step="0.01"
                            required
                        >
                        <span>m³</span>
                    </div>
                    @error('valor_m3')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field form-field-wide">
                    <label for="observacion">Observación</label>
                    <input
                        id="observacion"
                        name="observacion"
                        type="text"
                        value="{{ old('observacion', $lectura->observacion) }}"
                        maxlength="255"
                        required
                    >
                    @error('observacion')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <p class="field-hint reading-form-hint">El valor ingresado es la lectura acumulada del medidor, no el consumo del periodo.</p>

            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('lecturas.index') }}">Cancelar</a>
                <button class="button button-primary" type="submit">Guardar cambios</button>
            </div>
        </form>
    </section>
@endsection
