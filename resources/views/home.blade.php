@extends('layouts.app')

@section('title', 'Inicio | Cooperativa de Agua')

@section('content')
    <section class="page-heading" id="resumen">
        <div>
            <p class="eyebrow">RESUMEN OPERATIVO</p>
            <h1>Consumo de agua</h1>
            <p class="page-description">Revisa las lecturas recientes y detecta domicilios que superan su límite mensual.</p>
        </div>
        <div class="updated-pill">
            <span class="status-pulse"></span>
            Información actualizada
        </div>
    </section>

    <section class="stats-grid" aria-label="Indicadores de consumo">
        <article class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Medidores registrados</span>
                <span class="stat-icon icon-blue" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="8.5"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>
                </span>
            </div>
            <strong class="stat-value">{{ number_format($resumen['medidores']) }}</strong>
            <span class="stat-note">En el sistema</span>
        </article>

        <article class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Domicilios en alerta</span>
                <span class="stat-icon icon-orange" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M12 3 2.8 19h18.4L12 3Z"/>
                        <path d="M12 9v4m0 3h.01"/>
                    </svg>
                </span>
            </div>
            <strong class="stat-value">{{ number_format($resumen['alertas']) }}</strong>
            <span class="stat-note">Sobre el límite definido</span>
        </article>

        <article class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Consumo del periodo</span>
                <span class="stat-icon icon-cyan" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M12 2.8C9.4 6.5 5.5 10.1 5.5 14.1a6.5 6.5 0 0 0 13 0c0-4-3.9-7.6-6.5-11.3Z"/>
                    </svg>
                </span>
            </div>
            <strong class="stat-value">{{ number_format($resumen['consumo_total'], 2, ',', '.') }} <small>m³</small></strong>
            <span class="stat-note">Suma de consumos calculados</span>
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
            <strong class="stat-value">{{ number_format($resumen['brecha_total'], 2, ',', '.') }} <small>m³</small></strong>
            <span class="stat-note">Consumo por encima del límite</span>
        </article>
    </section>

    <section class="dashboard-section" id="alertas">
        <div class="section-heading">
            <div>
                <p class="eyebrow">ATENCIÓN PRIORITARIA</p>
                <h2>Domicilios para revisar hoy</h2>
            </div>
            <span class="section-count">{{ $alertas->count() }} {{ $alertas->count() === 1 ? 'alerta' : 'alertas' }}</span>
        </div>

        @if ($alertas->isEmpty())
            <div class="empty-alert">
                <span class="empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="m5 12 4 4L19 6"/>
                    </svg>
                </span>
                <div>
                    <strong>No hay medidores sobre el límite</strong>
                    <p>Cuando una lectura supere el límite mensual, el domicilio aparecerá aquí.</p>
                </div>
            </div>
        @else
            <div class="alert-list">
                @foreach ($alertas as $medidor)
                    <article class="alert-card">
                        <span class="alert-mark" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M12 3 2.8 19h18.4L12 3Z"/>
                                <path d="M12 9v4m0 3h.01"/>
                            </svg>
                        </span>
                        <div class="alert-main">
                            <div class="alert-title-row">
                                <strong>Medidor {{ $medidor->codigo }}</strong>
                                <span class="status-badge status-danger">Consumo excedido</span>
                            </div>
                            <p>{{ $medidor->domicilio }}</p>
                        </div>
                        <div class="alert-metric">
                            <span>Consumo</span>
                            <strong>{{ number_format($medidor->consumo_m3, 2, ',', '.') }} m³</strong>
                        </div>
                        <div class="alert-metric">
                            <span>Límite</span>
                            <strong>{{ number_format($medidor->limite_m3, 2, ',', '.') }} m³</strong>
                        </div>
                        <div class="alert-gap">
                            <span>Brecha</span>
                            <strong>+{{ number_format($medidor->brecha_m3, 2, ',', '.') }} m³</strong>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section class="dashboard-section meter-section" id="medidores">
        <div class="section-heading">
            <div>
                <p class="eyebrow">LECTURAS RECIENTES</p>
                <h2>Estado de medidores</h2>
            </div>
            <span class="section-count">{{ $medidores->count() }} en total</span>
        </div>

        <div class="table-card">
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Medidor / domicilio</th>
                            <th>Última lectura</th>
                            <th>Consumo periodo</th>
                            <th>Límite mensual</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($medidores as $medidor)
                            <tr>
                                <td>
                                    <div class="meter-cell">
                                        <span class="meter-code">{{ $medidor->codigo }}</span>
                                        <span class="meter-info">
                                            <strong>Medidor {{ $medidor->codigo }}</strong>
                                            <small>{{ $medidor->domicilio }}</small>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    @if ($medidor->lectura_actual)
                                        <span class="reading-value">{{ number_format($medidor->lectura_actual->valor_m3, 2, ',', '.') }} m³</span>
                                        <small class="cell-subtitle">{{ \Illuminate\Support\Carbon::parse($medidor->lectura_actual->fecha_lectura)->format('d/m/Y') }}</small>
                                    @else
                                        <span class="cell-muted">Sin lecturas</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($medidor->consumo_m3 !== null)
                                        <span class="reading-value">{{ number_format($medidor->consumo_m3, 2, ',', '.') }} m³</span>
                                    @else
                                        <span class="cell-muted">Pendiente</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($medidor->limite_m3 !== null)
                                        <span class="reading-value">{{ number_format($medidor->limite_m3, 2, ',', '.') }} m³</span>
                                    @else
                                        <span class="cell-muted">Sin definir</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($medidor->en_exceso)
                                        <span class="status-badge status-danger">Revisar</span>
                                    @elseif ($medidor->limite_m3 === null)
                                        <span class="status-badge status-neutral">Sin límite</span>
                                    @elseif ($medidor->consumo_m3 === null)
                                        <span class="status-badge status-neutral">Sin datos</span>
                                    @else
                                        <span class="status-badge status-ok">Dentro del límite</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="table-empty">Aún no hay medidores registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <p class="table-footnote">Consumo del periodo = última lectura − lectura anterior. Solo se genera alerta si el consumo supera un límite definido.</p>
        </div>
    </section>
@endsection
