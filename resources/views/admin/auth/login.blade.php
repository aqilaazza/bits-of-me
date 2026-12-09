<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">

        <title>Admin Login — {{ config('app.name') }}</title>

        @fonts

        <style>
            :root {
                color-scheme: light;
                --bg: #f8f6f2;
                --card: #ffffff;
                --text: #49382d;
                --muted: #675c56;
                --soft: #725944;
                --border: #d8c8b8;
                --accent: #49382d;
                --accent-text: #ffffff;
                --error: #b91c1c;
                --error-bg: #fdf2f0;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-height: 100vh;
                display: grid;
                grid-template-columns: 1fr;
                background: var(--bg);
                color: var(--text);
                font-family: 'DM Sans', ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            }

            .photo {
                display: none;
                position: relative;
                overflow: hidden;
                background: var(--accent);
            }

            /* Foto diberi nuansa cokelat hangat */
            .photo-image {
                position: absolute;
                inset: 0;
                background: url('{{ asset('images/login.jpeg') }}') center / cover no-repeat;
                filter: sepia(0.55) saturate(1.15) contrast(0.95);
            }

            .photo::after {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(to top, rgba(73, 56, 45, 0.85), rgba(73, 56, 45, 0.35) 60%, rgba(73, 56, 45, 0.2));
                mix-blend-mode: multiply;
            }

            .photo-text {
                position: absolute;
                right: 2.5rem;
                bottom: 2.5rem;
                left: 2.5rem;
                z-index: 1;
                color: #fff;
            }

            .photo-text p {
                margin: 0;
                font-family: 'Playfair Display', Georgia, serif;
                font-size: 2rem;
                line-height: 1.25;
            }

            .photo-text small {
                display: block;
                margin-top: 0.5rem;
                font-family: 'Spline Sans Mono', ui-monospace, monospace;
                font-size: 0.75rem;
                letter-spacing: 0.04em;
                text-transform: uppercase;
                opacity: 0.85;
            }

            .panel {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 1.5rem;
                min-height: 100vh;
                padding: 1.5rem;
            }

            @media (min-width: 900px) {
                body {
                    grid-template-columns: 1.1fr 1fr;
                }

                .photo {
                    display: block;
                }
            }

            .brand {
                font-family: 'Playfair Display', Georgia, serif;
                font-size: 1.5rem;
                font-weight: 500;
                letter-spacing: -0.02em;
                color: var(--text);
                text-decoration: none;
            }

            .card {
                width: 100%;
                max-width: 26rem;
                padding: 2.5rem 2rem;
                background: var(--card);
                border: 1px solid var(--border);
                border-radius: 0.5rem;
            }

            .eyebrow {
                margin: 0 0 0.5rem;
                color: var(--soft);
                font-family: 'Spline Sans Mono', ui-monospace, monospace;
                font-size: 0.75rem;
                letter-spacing: 0.04em;
                text-transform: uppercase;
            }

            h1 {
                margin: 0 0 0.375rem;
                font-family: 'Playfair Display', Georgia, serif;
                font-size: 2rem;
                font-weight: 500;
                line-height: 1.2;
            }

            .subtitle {
                margin: 0 0 1.75rem;
                color: var(--muted);
                font-size: 0.875rem;
                line-height: 1.5;
            }

            .alert {
                margin-bottom: 1.25rem;
                padding: 0.75rem 1rem;
                border: 1px solid #efc9c4;
                border-radius: 0.375rem;
                background: var(--error-bg);
                color: var(--error);
                font-size: 0.875rem;
            }

            label {
                display: block;
                margin-bottom: 0.375rem;
                font-size: 0.8125rem;
                font-weight: 500;
            }

            input {
                width: 100%;
                padding: 0.75rem 0.875rem;
                border: 1px solid var(--border);
                border-radius: 0.375rem;
                background: #fff;
                color: var(--text);
                font: inherit;
                font-size: 0.9375rem;
            }

            input:focus {
                border-color: var(--accent);
                outline: 2px solid rgba(73, 56, 45, 0.15);
                outline-offset: 1px;
            }

            .field {
                margin-bottom: 1.125rem;
            }

            .field-error {
                margin: 0.375rem 0 0;
                color: var(--error);
                font-size: 0.8125rem;
            }

            button {
                width: 100%;
                margin-top: 0.5rem;
                padding: 0.8rem 1rem;
                border: 0;
                border-radius: 9999px;
                background: var(--accent);
                color: var(--accent-text);
                font: inherit;
                font-size: 0.875rem;
                font-weight: 500;
                letter-spacing: 0.01em;
                cursor: pointer;
            }

            button:hover {
                opacity: 0.88;
            }

            .password-wrap {
                position: relative;
            }

            .password-wrap input {
                padding-right: 3rem;
            }

            .toggle-password {
                position: absolute;
                top: 50%;
                right: 0.5rem;
                transform: translateY(-50%);
                display: grid;
                place-items: center;
                width: 2.25rem;
                height: 2.25rem;
                margin: 0;
                padding: 0;
                border-radius: 0.375rem;
                background: transparent;
                color: var(--muted);
            }

            .toggle-password:hover {
                background: var(--bg);
                color: var(--text);
                opacity: 1;
            }

            .toggle-password svg {
                width: 1.25rem;
                height: 1.25rem;
            }

            .toggle-password .icon-hide {
                display: none;
            }

            .toggle-password[aria-pressed='true'] .icon-show {
                display: none;
            }

            .toggle-password[aria-pressed='true'] .icon-hide {
                display: block;
            }

            .back {
                color: var(--muted);
                font-size: 0.8125rem;
                text-decoration: none;
            }

            .back:hover {
                color: var(--text);
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
        <aside class="photo" aria-hidden="true">
            <div class="photo-image"></div>
            <div class="photo-text">
                <p>Quiet work,<br>thoughtfully done.</p>
                <small>Bits of Me · Admin</small>
            </div>
        </aside>

        <div class="panel">
        <a href="{{ url('/') }}" class="brand">Bits of Me</a>

        <main class="card">
            <p class="eyebrow">Administrator</p>
            <h1>Welcome back</h1>
            <p class="subtitle">Sign in with your administrator account.</p>

            @if ($errors->any())
                <div class="alert" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}">
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                    >
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="password-wrap">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                        >
                        <button type="button" class="toggle-password" id="toggle-password" aria-label="Show password" aria-pressed="false">
                            <svg class="icon-show" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg class="icon-hide" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 3l18 18M10.6 5.1A9.6 9.6 0 0 1 12 5c6.4 0 10 7 10 7a17 17 0 0 1-3.2 4M6.5 6.6C3.6 8.4 2 12 2 12s3.6 7 10 7c1.7 0 3.2-.4 4.5-1M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit">Log in</button>
            </form>
        </main>

        <a href="{{ url('/') }}" class="back">← Back to website</a>
        </div>
        <script>
            (function () {
                var input = document.getElementById('password');
                var toggle = document.getElementById('toggle-password');

                toggle.addEventListener('click', function () {
                    var show = input.type === 'password';

                    input.type = show ? 'text' : 'password';
                    toggle.setAttribute('aria-pressed', String(show));
                    toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                });
            })();
        </script>
    </body>
</html>