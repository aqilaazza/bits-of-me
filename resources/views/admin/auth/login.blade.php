<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">

        <title>Admin Login — {{ config('app.name') }}</title>

        <style>
            :root {
                color-scheme: light dark;
                --bg: #f5f5f4;
                --card: #ffffff;
                --text: #1b1b18;
                --muted: #706f6c;
                --border: #e3e3e0;
                --accent: #1b1b18;
                --accent-text: #ffffff;
                --error: #b91c1c;
                --error-bg: #fef2f2;
            }

            @media (prefers-color-scheme: dark) {
                :root {
                    --bg: #0a0a0a;
                    --card: #161615;
                    --text: #ededec;
                    --muted: #a1a09a;
                    --border: #3e3e3a;
                    --accent: #ededec;
                    --accent-text: #1b1b18;
                    --error: #fca5a5;
                    --error-bg: #2a1315;
                }
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 1.5rem;
                background: var(--bg);
                color: var(--text);
                font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            }

            .card {
                width: 100%;
                max-width: 24rem;
                padding: 2rem;
                background: var(--card);
                border: 1px solid var(--border);
                border-radius: 0.5rem;
            }

            h1 {
                margin: 0 0 0.25rem;
                font-size: 1.375rem;
                font-weight: 600;
            }

            .subtitle {
                margin: 0 0 1.5rem;
                color: var(--muted);
                font-size: 0.875rem;
            }

            .alert {
                margin-bottom: 1rem;
                padding: 0.75rem;
                border-radius: 0.375rem;
                background: var(--error-bg);
                color: var(--error);
                font-size: 0.875rem;
            }

            label {
                display: block;
                margin-bottom: 0.375rem;
                font-size: 0.875rem;
                font-weight: 500;
            }

            input {
                width: 100%;
                padding: 0.625rem 0.75rem;
                border: 1px solid var(--border);
                border-radius: 0.375rem;
                background: transparent;
                color: var(--text);
                font: inherit;
            }

            input:focus {
                outline: 2px solid var(--accent);
                outline-offset: 1px;
            }

            .field {
                margin-bottom: 1rem;
            }

            .field-error {
                margin: 0.375rem 0 0;
                color: var(--error);
                font-size: 0.8125rem;
            }

            button {
                width: 100%;
                padding: 0.7rem 1rem;
                border: 0;
                border-radius: 0.375rem;
                background: var(--accent);
                color: var(--accent-text);
                font: inherit;
                font-weight: 600;
                cursor: pointer;
            }

            button:hover {
                opacity: 0.9;
            }
        </style>
    </head>
    <body>
        <main class="card">
            <h1>Admin Login</h1>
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
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                    >
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit">Log in</button>
            </form>
        </main>
    </body>
</html>
