@extends('layouts.app')

@section('title', 'Registrar lectura | Cooperativa de Agua')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">LECTURAS</p>
            <h1>Registrar lectura</h1>
            <p class="page-description">Registra el valor acumulado del medidor. El sistema lo comparará con la lectura anterior.</p>
        </div>
    </section>

    <section class="form-card">
        <div class="form-card-heading">
            <span class="form-card-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="8.5"/>
                    <path d="M12 7v5l3 2M8 3.8 6.5 5.3M16 3.8l1.5 1.5"/>
                </svg>
            </span>
            <div>
                <h2>Datos de la lectura</h2>
                <p>Selecciona el domicilio y registra la fecha y el valor que muestra el medidor.</p>
            </div>
        </div>

        @if ($medidores->isEmpty())
            <div class="empty-alert">
                <div>
                    <strong>No hay medidores activos disponibles</strong>
                    <p>Registra o activa un medidor antes de ingresar una lectura.</p>
                </div>
                <a class="button button-primary" href="{{ route('medidores.create') }}">Registrar medidor</a>
            </div>
        @else
            <form method="POST" action="{{ route('lecturas.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="form-field form-field-wide">
                        <label for="id_medidor">Domicilio / medidor</label>
                        <select id="id_medidor" name="id_medidor" required>
                            <option value="">Selecciona un medidor</option>
                            @foreach ($medidores as $medidor)
                                <option value="{{ $medidor->id_medidor }}" @selected((string) old('id_medidor') === (string) $medidor->id_medidor)>
                                    {{ $medidor->codigo }} — {{ $medidor->domicilio }}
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
                            value="{{ old('fecha_lectura', today()->toDateString()) }}"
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
                                value="{{ old('valor_m3') }}"
                                min="0"
                                max="999999.99"
                                step="0.01"
                                placeholder="Ej. 125.50"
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
                            value="{{ old('observacion') }}"
                            maxlength="255"
                            placeholder="Nota sobre la lectura (requerida)"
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
                    <button class="button button-primary" type="submit">Guardar lectura</button>
                </div>
            </form>
        @endif
    </section>
@endsection
