<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ config('app.name', 'RecordWise') }} - @yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
    <style>
        body {
            margin: 0;
            font-family: 'Inter', system-ui, sans-serif;
            background: linear-gradient(135deg, #f0f4ff, #e6e9ff);
            color: #2c3e50;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(8px);
            padding: 1rem 2rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        main {
            flex: 1;
            padding: 2rem;
        }
        nav a {
            margin-right: 1rem;
            color: #34495e;
            text-decoration: none;
            font-weight: 600;
            transition: color .2s;
        }
        nav a:hover { color: #1abc9c; }
        footer {
            text-align: center;
            padding: 1rem;
            font-size: .9rem;
            color: #7f8c8d;
        }
        @media (prefers-color-scheme: dark) {
            body { background: #1e272e; color: #ecf0f1; }
            header { background: rgba(44,62,80,0.8); }
            nav a { color: #bdc3c7; }
            nav a:hover { color: #1abc9c; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <header>
        <h1>{{ config('app.name', 'RecordWise') }}</h1>
        <nav>
            @auth
                <a href="{{ route('super.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.dashboard') }}">Admin Home</a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" style="background:none;border:none;color:inherit;cursor:pointer;">Logout</button>
                </form>
            @endauth
        </nav>
    </header>
    <main>
        @yield('content')
    </main>
    <footer>
        © {{ date('Y') }} RecordWise
    </footer>
    @stack('scripts')
</body>
</html>
