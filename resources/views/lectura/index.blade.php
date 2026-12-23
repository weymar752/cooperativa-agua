@extends('layouts.app')

@section('title', 'Lecturas | Cooperativa de Agua')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">REGISTRO DE CONSUMO</p>
            <h1>Lecturas</h1>
            <p class="page-description">Consulta las lecturas acumuladas registradas por domicilio y operador.</p>
        </div>
        <a class="button button-primary" href="{{ route('lecturas.create') }}">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Registrar lectura
        </a>
    </section>

    <section class="table-card meter-crud-card">
        <div class="table-card-heading">
            <div>
                <h2>Historial de lecturas</h2>
                <p>{{ $lecturas->total() }} {{ $lecturas->total() === 1 ? 'lectura registrada' : 'lecturas registradas' }}</p>
            </div>
        </div>
        <div class="reading-filter-bar">
            <form method="GET" action="{{ route('lecturas.index') }}" class="reading-filter-form" role="search">
                <div class="reading-filter-controls">
                    <div class="reading-filter-field">
                        <label for="buscar">Buscar medidor o domicilio</label>
                        <input
                            id="buscar"
                            class="reading-filter-input"
                            name="buscar"
                            type="search"
                            value="{{ $buscar }}"
                            placeholder="Ej. MED-001 o Barrio Centro"
                        >
                    </div>
                    <div class="reading-filter-field">
                        <label for="medidor">Filtrar por domicilio</label>
                        <select id="medidor" class="reading-filter-select" name="medidor">
                            <option value="">Todos los medidores</option>
                            @foreach ($medidores as $medidor)
                                <option
                                    value="{{ $medidor->id_medidor }}"
                                    @selected((string) $medidorSeleccionado === (string) $medidor->id_medidor)
                                >
                                    {{ $medidor->codigo }} — {{ $medidor->domicilio }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="reading-filter-actions">
                        <button class="button button-secondary" type="submit">Filtrar</button>
                        @if ($buscar !== '' || $medidorSeleccionado !== '')
                            <a class="button button-secondary" href="{{ route('lecturas.index') }}">Limpiar</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
        <div class="table-scroll">
            <table class="crud-table reading-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Medidor / domicilio</th>
                        <th>Lectura acumulada</th>
                        <th>Límite mensual</th>
                        <th>Brecha</th>
                        <th>Registrada por</th>
                        <th>Observación</th>
                        <th class="actions-heading">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lecturas as $lectura)
                        <tr>
                            <td class="reading-date">{{ $lectura->fecha_lectura->format('d/m/Y') }}</td>
                            <td>
                                <div class="meter-cell">
                                    <span class="meter-code">{{ mb_substr($lectura->medidor->codigo, 0, 2) }}</span>
                                    <span class="meter-info">
                                        <strong>{{ $lectura->medidor->codigo }}</strong>
                                        <small>{{ $lectura->medidor->domicilio }}</small>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="reading-value">{{ number_format((float) $lectura->valor_m3, 2, ',', '.') }} m³</span>
                            </td>
                            <td>
                                @if ($lectura->medidor->limite_m3 !== null)
                                    <span class="reading-value">{{ number_format((float) $lectura->medidor->limite_m3, 2, ',', '.') }} m³</span>
                                @else
                                    <span class="cell-muted">Sin límite</span>
                                @endif
                            </td>
                            <td>
                                @if ($lectura->brecha_m3 !== null)
                                    <span class="{{ $lectura->brecha_m3 > 0 ? 'reading-breach-over' : 'reading-breach-within' }}">
                                        @if ($lectura->brecha_m3 > 0)+@endif{{ number_format($lectura->brecha_m3, 2, ',', '.') }} m³
                                    </span>
                                    <small class="cell-subtitle">
                                        Consumo: {{ number_format((float) $lectura->valor_m3 - (float) $lectura->valor_anterior_m3, 2, ',', '.') }} m³
                                    </small>
                                @elseif ($lectura->medidor->limite_m3 === null)
                                    <span class="cell-muted">Sin límite</span>
                                @else
                                    <span class="cell-muted">Sin lectura anterior</span>
                                @endif
                            </td>
                            <td>{{ $lectura->usuario->nombre }}</td>
                            <td class="reading-observation">{{ $lectura->observacion }}</td>
                            <td>
                                <div class="row-actions">
                                    <a class="button button-small button-secondary" href="{{ route('lecturas.edit', $lectura) }}">Editar</a>
                                    @if ($puedeEliminar)
                                        <form method="POST" action="{{ route('lecturas.destroy', $lectura) }}" data-confirm-delete="¿Eliminar esta lectura? También se recalcularán las alertas relacionadas.">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button button-small button-danger" type="submit">Eliminar</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="table-empty">
                                @if ($buscar !== '' || $medidorSeleccionado !== '')
                                    No se encontraron lecturas con los filtros seleccionados.
                                    <a class="inline-link" href="{{ route('lecturas.index') }}">Limpiar filtro</a>
                                @else
                                    Aún no hay lecturas registradas.
                                    <a class="inline-link" href="{{ route('lecturas.create') }}">Registra la primera</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($lecturas->hasPages())
            <div class="pagination-wrap">{{ $lecturas->links() }}</div>
        @endif
    </section>
@endsection
