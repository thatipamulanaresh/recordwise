<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Super Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        :root {
            --bg: #0f0f0f;
            --card-bg: rgba(255, 255, 255, 0.08);
            --primary: #4f46e5; /* indigo-600 */
            --accent: #f59e0b; /* amber-500 */
            --text: #e5e7eb; /* slate-200 */
        }
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .card {
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 30px rgba(0,0,0,0.5);
        }
        .btn {
            display: inline-block;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            text-decoration: none;
            color: #fff;
            background: var(--primary);
            transition: transform 0.2s, background 0.2s;
        }
        .btn:hover { background: #4338ca; transform: translateY(-2px); }
        .btn.accent { background: var(--accent); }
        .btn.accent:hover { background: #d97706; }
        header {
            text-align: center;
            margin-bottom: 2rem;
        }
        h1 { font-size: 2.2rem; margin: 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.8rem; text-align: left; }
        th { background: rgba(255,255,255,0.1); }
        tr:nth-child(even) { background: rgba(255,255,255,0.05); }
        .status-badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 4px;
            font-size: 0.85rem;
            text-transform: capitalize;
        }
        .status-pending { background: #facc15; color: #1f2937; }
        .status-processing { background: #60a5fa; color: #1f2937; }
        .status-completed { background: #34d399; color: #1f2937; }
        .status-failed { background: #f87171; color: #1f2937; }
    </style>
</head>
<body>
    <header>
        <h1>Super Admin Dashboard</h1>
    </header>
    <div class="flex">
        <nav class="w-48 bg-card bg-opacity-20 backdrop-filter backdrop-blur-lg p-4 rounded-l-lg">
            <ul class="space-y-2">
                <li><a href="{{ route('super.schools.index') }}" class="block py-2 px-3 rounded hover:bg-gray-700">Schools</a></li>
                <li><a href="{{ route('super.classes.index') }}" class="block py-2 px-3 rounded hover:bg-gray-700">Classes</a></li>
                <li><a href="{{ route('super.sections.index') }}" class="block py-2 px-3 rounded hover:bg-gray-700">Sections</a></li>
                <li><a href="{{ route('super.subjects.index') }}" class="block py-2 px-3 rounded hover:bg-gray-700">Subjects</a></li>
            </ul>
        </nav>
        <div class="flex-1">
            @yield('content')
        </div>
    </div>

</body>
</html>
