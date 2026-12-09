<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">

        <title>Admin — {{ config('app.name') }}</title>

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
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-height: 100vh;
                background: var(--bg);
                color: var(--text);
                font-family: 'DM Sans', ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            }

            .bar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                padding: 1.25rem 1.5rem;
                border-bottom: 1px solid var(--border);
                background: var(--card);
            }

            .brand {
                font-family: 'Playfair Display', Georgia, serif;
                font-size: 1.5rem;
                font-weight: 500;
                letter-spacing: -0.02em;
                color: var(--text);
                text-decoration: none;
            }

            .logout {
                margin: 0;
            }

            .logout button {
                padding: 0.55rem 1.1rem;
                border: 1px solid var(--border);
                border-radius: 9999px;
                background: transparent;
                color: var(--text);
                font: inherit;
                font-size: 0.8125rem;
                font-weight: 500;
                cursor: pointer;
            }

            .logout button:hover {
                background: var(--accent);
                color: var(--accent-text);
                border-color: var(--accent);
            }

            main {
                max-width: 64rem;
                margin: 0 auto;
                padding: 3rem 1.5rem;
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
                margin: 0 0 0.5rem;
                font-family: 'Playfair Display', Georgia, serif;
                font-size: 2.25rem;
                font-weight: 500;
                line-height: 1.2;
            }

            .subtitle {
                margin: 0 0 2.5rem;
                max-width: 34rem;
                color: var(--muted);
                font-size: 0.9375rem;
                line-height: 1.6;
            }

            .grid {
                display: grid;
                gap: 1rem;
                grid-template-columns: repeat(auto-fit, minmax(15rem, 1fr));
            }

            .card {
                padding: 1.5rem;
                background: var(--card);
                border: 1px solid var(--border);
                border-radius: 0.5rem;
                text-decoration: none;
                color: inherit;
                transition: border-color 0.15s ease;
            }

            .card:hover {
                border-color: var(--accent);
            }

            .card h2 {
                margin: 0 0 0.375rem;
                font-family: 'Playfair Display', Georgia, serif;
                font-size: 1.25rem;
                font-weight: 500;
            }

            .card p {
                margin: 0;
                color: var(--muted);
                font-size: 0.875rem;
                line-height: 1.5;
            }

            .foot {
                margin-top: 2.5rem;
                font-size: 0.8125rem;
            }

            .foot a {
                color: var(--muted);
                text-decoration: none;
            }

            .foot a:hover {
                color: var(--text);
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
        <header class="bar">
            <a href="{{ url('/') }}" class="brand">Bits of Me</a>

            <form method="POST" action="{{ route('admin.logout') }}" class="logout">
                @csrf
                <button type="submit">Log out</button>
            </form>
        </header>

        <main>
            <p class="eyebrow">Administrator</p>
            <h1>Welcome back, {{ auth()->user()->name }}</h1>
            <p class="subtitle">This is your admin dashboard. Manage the content that appears on your public portfolio.</p>

            <div class="grid">
                <a href="{{ route('home') }}" class="card">
                    <h2>View Website</h2>
                    <p>Open the public portfolio to see how everything looks.</p>
                </a>
                <div class="card">
                    <h2>Projects</h2>
                    <p>Manage the case studies featured in your portfolio.</p>
                </div>
                <div class="card">
                    <h2>Skills</h2>
                    <p>Keep your skill groups and proficiencies up to date.</p>
                </div>
                <div class="card">
                    <h2>Experience</h2>
                    <p>Edit your professional and educational history.</p>
                </div>
            </div>

            <p class="foot">
                <a href="{{ url('/') }}">← Back to website</a>
            </p>
        </main>
    </body>
</html>
