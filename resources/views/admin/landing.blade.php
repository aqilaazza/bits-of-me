<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">

        <title>Admin — {{ config('app.name') }}</title>

        <style>
            :root {
                color-scheme: light dark;
                --bg: #f5f5f4;
                --card: #ffffff;
                --text: #1b1b18;
                --muted: #706f6c;
                --border: #e3e3e0;
            }

            @media (prefers-color-scheme: dark) {
                :root {
                    --bg: #0a0a0a;
                    --card: #161615;
                    --text: #ededec;
                    --muted: #a1a09a;
                    --border: #3e3e3a;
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
                max-width: 32rem;
                padding: 2rem;
                background: var(--card);
                border: 1px solid var(--border);
                border-radius: 0.5rem;
            }

            h1 {
                margin: 0 0 0.5rem;
                font-size: 1.375rem;
                font-weight: 600;
            }

            p {
                margin: 0;
                color: var(--muted);
                line-height: 1.6;
            }

            p + p {
                margin-top: 0.75rem;
            }

            .logout-form {
                margin-top: 1.5rem;
            }

            .logout-button {
                padding: 0.625rem 1rem;
                border: 1px solid var(--border);
                border-radius: 0.375rem;
                background: transparent;
                color: var(--text);
                font: inherit;
                font-weight: 600;
                cursor: pointer;
            }

            .logout-button:hover {
                opacity: 0.8;
            }
        </style>
    </head>
    <body>
        <main class="card">
            <h1>Admin area</h1>
            <p>You are signed in as {{ auth()->user()->name }}.</p>
            <p>The admin dashboard will be implemented in the next step.</p>

            <form method="POST" action="{{ route('admin.logout') }}" class="logout-form">
                @csrf
                <button type="submit" class="logout-button">Log out</button>
            </form>
        </main>
    </body>
</html>
