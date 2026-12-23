<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f3f8fc">
    <title>@yield('title', 'Cooperativa de Agua')</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar" id="app-sidebar">
            <a class="brand" href="{{ route('home') }}" aria-label="Cooperativa de Agua, inicio">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M12 2.8C9.4 6.5 5.5 10.1 5.5 14.1a6.5 6.5 0 0 0 13 0c0-4-3.9-7.6-6.5-11.3Z" fill="currentColor"/>
                        <path d="M9 15.2c.2 1.5 1.2 2.4 2.7 2.7" stroke="#0785bd" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="brand-copy">
                    <strong>Agua Viva</strong>
                    <small>Cooperativa</small>
                </span>
            </a>

            <p class="nav-caption">MENÚ PRINCIPAL</p>
            <nav class="main-nav" aria-label="Navegación principal">
                <a class="nav-item active" href="#resumen" aria-current="page">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/>
                        <rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/>
                        <rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/>
                        <rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/>
                    </svg>
                    <span>Resumen</span>
                </a>
                <a class="nav-item" href="#alertas">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9Z"/>
                        <path d="M10 21h4"/>
                    </svg>
                    <span>Alertas de consumo</span>
                    @if ($alertas->isNotEmpty())
                        <span class="nav-count">{{ $alertas->count() }}</span>
                    @endif
                </a>
                <a class="nav-item" href="#medidores">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="8.5"/>
                        <path d="M12 7v5l3 2"/>
                        <path d="M8 3.8 6.5 5.3M16 3.8l1.5 1.5"/>
                    </svg>
                    <span>Medidores</span>
                </a>
            </nav>

            <div class="sidebar-bottom">
                <div class="profile">
                    <span class="avatar">{{ mb_substr(auth()->user()->nombre, 0, 1) }}</span>
                    <span class="profile-copy">
                        <strong>{{ auth()->user()->nombre }}</strong>
                        <small>Personal de cooperativa</small>
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-button" type="submit">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M10 17l5-5-5-5M15 12H3"/>
                            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                        </svg>
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </aside>

        <button class="sidebar-backdrop" id="sidebar-backdrop" type="button" aria-label="Cerrar menú"></button>

        <main class="main-content">
            <header class="topbar">
                <button class="menu-toggle" id="menu-toggle" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="app-sidebar">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="topbar-title">
                    <span class="topbar-kicker">Cooperativa de Agua</span>
                    <span class="topbar-section">Panel de control</span>
                </div>
                <div class="topbar-date">
                    <span class="date-dot"></span>
                    {{ now()->format('d/m/Y') }}
                </div>
            </header>

            <div class="page-content">
                @yield('content')
            </div>
        </main>
    </div>

    <script src="{{ asset('js/site.js') }}" defer></script>
</body>
</html>