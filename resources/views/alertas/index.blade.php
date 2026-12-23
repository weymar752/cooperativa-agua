@extends('layouts.app')

@section('title', 'Alertas de consumo | Cooperativa de Agua')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">SEGUIMIENTO DE CONSUMO</p>
            <h1>Alertas de consumo</h1>
            <p class="page-description">Domicilios cuyo consumo registrado superó el límite mensual definido.</p>
        </div>
    </section>

    <section class="stats-grid alert-summary" aria-label="Resumen de alertas">
        <article class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Alertas registradas</span>
                <span class="stat-icon icon-orange" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M12 3 2.8 19h18.4L12 3Z"/>
                        <path d="M12 9v4m0 3h.01"/>
                    </svg>
                </span>
            </div>
            <strong class="stat-value">{{ number_format($resumen->total) }}</strong>
            <span class="stat-note">Excesos guardados en el sistema</span>
        </article>

        <article class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Brecha acumulada</span>
                <span class="stat-icon icon-red" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M4 17 10 11l4 4 6-8"/>
                        <path d="M14 7h6v6"/>
                    </svg>
                </span>
            </div>
            <strong class="stat-value">{{ number_format((float) $resumen->brecha_total, 2, ',', '.') }} <small>m³</small></strong>
            <span class="stat-note">Suma de los consumos por encima del límite</span>
        </article>
    </section>

    <section class="table-card meter-crud-card alert-table-card">
        <div class="table-card-heading">
            <div>
                <h2>Historial de alertas</h2>
                <p>Se genera una alerta cuando el consumo del periodo es mayor que el límite.</p>
            </div>
            <span class="section-count">{{ $alertas->total() }} {{ $alertas->total() === 1 ? 'registro' : 'registros' }}</span>
        </div>

        <div class="table-scroll">
            <table class="crud-table alert-table">
                <thead>
                    <tr>
                        <th>Fecha de alerta</th>
                        <th>Domicilio / medidor</th>
                        <th>Consumo</th>
                        <th>Límite</th>
                        <th>Brecha</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($alertas as $alerta)
                        <tr>
                            <td>
                                <span class="reading-date">{{ \Illuminate\Support\Carbon::parse($alerta->fecha_generacion)->format('d/m/Y') }}</span>
                                <small class="cell-subtitle">Lectura: {{ \Illuminate\Support\Carbon::parse($alerta->fecha_lectura)->format('d/m/Y') }}</small>
                            </td>
                            <td>
                                <div class="meter-cell">
                                    <span class="meter-code">{{ mb_substr($alerta->codigo, 0, 2) }}</span>
                                    <span class="meter-info">
                                        <strong>{{ $alerta->codigo }}</strong>
                                        <small>{{ $alerta->domicilio }}</small>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="reading-value">{{ number_format((float) $alerta->consumo_m3, 2, ',', '.') }} m³</span>
                                <small class="cell-subtitle">Lectura: {{ number_format((float) $alerta->valor_m3, 2, ',', '.') }} m³</small>
                            </td>
                            <td>
                                <span class="reading-value">{{ number_format((float) $alerta->limite_m3, 2, ',', '.') }} m³</span>
                            </td>
                            <td>
                                <span class="alert-breach">+{{ number_format((float) $alerta->brecha_m3, 2, ',', '.') }} m³</span>
                            </td>
                            <td>
                                @php
                                    $estadoAlerta = str_replace('_', ' ', $alerta->estado);
                                    $claseEstado = match ($alerta->estado) {
                                        'pendiente' => 'status-danger',
                                        'en_revision' => 'status-warning',
                                        'resuelta', 'cerrada' => 'status-ok',
                                        default => 'status-neutral',
                                    };
                                @endphp
                                <span class="status-badge {{ $claseEstado }}">{{ ucfirst($estadoAlerta) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="alert-empty">
                                    <span class="empty-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <path d="m5 12 4 4L19 6"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <strong>No hay alertas registradas</strong>
                                        <p>Las alertas aparecerán aquí cuando una lectura supere el límite del medidor.</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($alertas->hasPages())
            <div class="pagination-wrap">{{ $alertas->links() }}</div>
        @endif
    </section>
@endsection
