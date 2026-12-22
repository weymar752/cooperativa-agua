<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#eaf8ff">
    <title>Iniciar sesión | Cooperativa de Agua</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            --ink: #12324b;
            --muted: #698296;
            --blue: #087fbd;
            --blue-dark: #075985;
            --line: #dceaf2;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            overflow-x: hidden;
            padding: 32px 20px;
            color: var(--ink);
            background:
                radial-gradient(circle at 12% 18%, rgba(116, 218, 245, .3), transparent 28rem),
                radial-gradient(circle at 90% 86%, rgba(75, 171, 224, .18), transparent 30rem),
                linear-gradient(135deg, #f8fdff 0%, #eaf8ff 52%, #f5fbff 100%);
        }

        .login-card {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: minmax(340px, 1fr) minmax(300px, .92fr);
            width: min(920px, 100%);
            min-height: 570px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, .9);
            border-radius: 28px;
            background: rgba(255, 255, 255, .94);
            box-shadow: 0 28px 80px rgba(20, 78, 111, .16);
        }

        .form-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: clamp(36px, 6vw, 68px);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 42px;
            color: var(--blue-dark);
            font-size: 14px;
            font-weight: 750;
            letter-spacing: .02em;
        }

        .brand-mark {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            border-radius: 14px;
            color: white;
            background: linear-gradient(145deg, #28b8dc, #087fbd);
            box-shadow: 0 8px 18px rgba(8, 127, 189, .24);
        }

        .brand-mark svg {
            width: 23px;
            height: 23px;
        }

        h1 {
            margin: 0;
            color: #12324b;
            font-size: clamp(30px, 4vw, 38px);
            letter-spacing: -.045em;
            line-height: 1.15;
        }

        .intro {
            margin: 12px 0 30px;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.6;
        }

        .field {
            margin-bottom: 19px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #29485f;
            font-size: 13px;
            font-weight: 700;
        }

        input {
            width: 100%;
            height: 50px;
            padding: 0 15px;
            border: 1px solid var(--line);
            border-radius: 12px;
            outline: none;
            color: var(--ink);
            background: #fbfdff;
            font: inherit;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        input::placeholder {
            color: #9aafbd;
        }

        input:focus {
            border-color: #3aa9d3;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(58, 169, 211, .13);
        }

        .error {
            margin: 7px 0 0;
            color: #b42318;
            font-size: 12px;
        }

        .submit {
            width: 100%;
            min-height: 51px;
            margin-top: 7px;
            border: 0;
            border-radius: 12px;
            color: #fff;
            background: linear-gradient(110deg, #0996c9, #0874b5);
            box-shadow: 0 10px 20px rgba(8, 127, 189, .22);
            cursor: pointer;
            font: inherit;
            font-weight: 750;
            transition: transform .2s, box-shadow .2s;
        }

        .submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 13px 24px rgba(8, 127, 189, .29);
        }

        .submit:focus-visible {
            outline: 3px solid #82d7f0;
            outline-offset: 3px;
        }

        .form-footer {
            margin: 22px 0 0;
            color: #8297a6;
            font-size: 12px;
            text-align: center;
        }

        .water-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            min-height: 100%;
            overflow: hidden;
            padding: 48px;
            color: #fff;
            background: linear-gradient(155deg, #31b9d8 0%, #0785bd 48%, #075985 100%);
        }

        .water-panel::before,
        .water-panel::after {
            position: absolute;
            content: "";
            pointer-events: none;
            border-radius: 50%;
        }

        .water-panel::before {
            top: -105px;
            right: -72px;
            width: 390px;
            height: 390px;
            background: radial-gradient(circle at 35% 32%, rgba(255, 255, 255, .58), rgba(191, 244, 255, .22) 34%, rgba(2, 91, 151, .08) 68%, transparent 70%);
        }

        .water-panel::after {
            top: 105px;
            left: -135px;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle at 50% 50%, rgba(119, 231, 244, .42), rgba(255, 255, 255, .06) 68%, transparent 70%);
        }

        .water-content {
            position: relative;
            z-index: 1;
            max-width: 330px;
        }

        .drop {
            display: grid;
            width: 54px;
            height: 54px;
            margin-bottom: 22px;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 18px;
            background: rgba(255, 255, 255, .15);
            backdrop-filter: blur(8px);
        }

        .drop svg {
            width: 28px;
            height: 28px;
        }

        .water-content h2 {
            margin: 0 0 12px;
            font-size: 27px;
            letter-spacing: -.035em;
            line-height: 1.2;
        }

        .water-content p {
            margin: 0;
            color: rgba(255, 255, 255, .84);
            font-size: 14px;
            line-height: 1.7;
        }

        @media (max-width: 720px) {
            body {
                padding: 20px 14px;
            }

            .login-card {
                grid-template-columns: 1fr;
                width: min(470px, 100%);
                min-height: auto;
                border-radius: 22px;
            }

            .form-panel {
                padding: 34px clamp(24px, 8vw, 42px) 30px;
            }

            .brand {
                margin-bottom: 32px;
            }

            .water-panel {
                min-height: 190px;
                padding: 28px 32px;
            }

            .water-content h2 {
                font-size: 22px;
            }

            .water-content p {
                max-width: 310px;
                font-size: 13px;
            }

            .drop {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>
<body>
    <main class="login-card">
        <section class="form-panel" aria-labelledby="login-title">
            <div class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M12 2.8C9.4 6.5 5.5 10.1 5.5 14.1a6.5 6.5 0 0 0 13 0c0-4-3.9-7.6-6.5-11.3Z" fill="currentColor"/>
                        <path d="M9 15.2c.2 1.5 1.2 2.4 2.7 2.7" stroke="#087fbd" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </span>
                <span>Cooperativa de Agua</span>
            </div>

            <h1 id="login-title">Bienvenido</h1>
            <p class="intro">Inicia sesión para administrar lecturas y revisar el consumo de agua.</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label for="correo">Correo electrónico</label>
                    <input
                        id="correo"
                        name="correo"
                        type="email"
                        value="{{ old('correo') }}"
                        placeholder="nombre@cooperativa.com"
                        autocomplete="username"
                        required
                        autofocus
                        aria-describedby="@error('correo') correo-error @enderror"
                    >
                    @error('correo')
                        <p class="error" id="correo-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Contraseña</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        placeholder="Ingresa tu contraseña"
                        autocomplete="current-password"
                        required
                    >
                    @error('password')
                        <p class="error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <button class="submit" type="submit">Iniciar sesión</button>
            </form>

            <p class="form-footer">Acceso exclusivo para el personal de la cooperativa</p>
        </section>

        <aside class="water-panel" aria-label="Sistema de control de consumo de agua">
            <div class="water-content">
                <span class="drop" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M12 2.8C9.4 6.5 5.5 10.1 5.5 14.1a6.5 6.5 0 0 0 13 0c0-4-3.9-7.6-6.5-11.3Z" stroke="white" stroke-width="1.5"/>
                        <path d="M9 15.2c.2 1.5 1.2 2.4 2.7 2.7" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </span>
                <h2>Cuidamos cada gota</h2>
                <p>Controla las lecturas, detecta consumos fuera del límite y atiende las alertas de forma oportuna.</p>
            </div>
        </aside>
    </main>
</body>
</html>