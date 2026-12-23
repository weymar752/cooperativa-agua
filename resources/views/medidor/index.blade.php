@extends('layouts.app')

@section('title', 'Medidores | Cooperativa de Agua')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">GESTIÓN DE DOMICILIOS</p>
            <h1>Medidores</h1>
            <p class="page-description">Administra los domicilios, sus medidores y sus límites mensuales.</p>
        </div>
        <a class="button button-primary" href="{{ route('medidores.create') }}">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Nuevo domicilio
        </a>
    </section>

    <section class="table-card meter-crud-card">
        <div class="table-card-heading">
            <div>
                <h2>Domicilios registrados</h2>
                <p>{{ $medidores->total() }} {{ $medidores->total() === 1 ? 'medidor registrado' : 'medidores registrados' }}</p>
            </div>
        </div>
        <div class="table-scroll">
            <table class="crud-table">
                <thead>
                    <tr>
                        <th>Medidor</th>
                        <th>Domicilio</th>
                        <th>Límite mensual</th>
                        <th>Estado</th>
                        <th class="actions-heading">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($medidores as $medidor)
                        <tr>
                            <td>
                                <div class="meter-cell">
                                    <span class="meter-code">{{ mb_substr($medidor->codigo, 0, 2) }}</span>
                                    <span class="meter-info">
                                        <strong>{{ $medidor->codigo }}</strong>
                                        <small>ID {{ $medidor->id_medidor }}</small>
                                    </span>
                                </div>
                            </td>
                            <td>{{ $medidor->domicilio }}</td>
                            <td>
                                @if ($medidor->limite_m3 !== null)
                                    <span class="reading-value">{{ number_format((float) $medidor->limite_m3, 2, ',', '.') }} m³</span>
                                @else
                                    <span class="cell-muted">Sin límite</span>
                                @endif
                            </td>
                            <td>
                                @if ($medidor->estado === 'activo')
                                    <span class="status-badge status-ok">Activo</span>
                                @else
                                    <span class="status-badge status-neutral">Inactivo</span>
                                @endif
                            </td>
                            <td>
                                <div class="row-actions">
                                    <a class="button button-small button-secondary" href="{{ route('medidores.edit', $medidor) }}">Editar</a>
                                    @if ($puedeEliminar)
                                        <form method="POST" action="{{ route('medidores.destroy', $medidor) }}" data-confirm-delete="¿Eliminar este medidor? Esta acción no se puede deshacer.">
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
                            <td colspan="5" class="table-empty">
                                Aún no hay domicilios registrados.
                                <a class="inline-link" href="{{ route('medidores.create') }}">Registra el primero</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($medidores->hasPages())
            <div class="pagination-wrap">{{ $medidores->links() }}</div>
        @endif
    </section>
@endsection