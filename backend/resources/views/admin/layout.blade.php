<!DOCTYPE html
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        :root {
            --bg: #f5f5f5;
            --card-bg: rgba(255,255,255,0.9);
            --primary: #3b82f6; /* blue-500 */
            --accent: #f59e0b; /* amber-500 */
            --text: #1f2937; /* gray-800 */
        }
        body {margin:0;font-family:'Inter',sans-serif;background: var(--bg);color: var(--text);min-height:100vh;display:flex;flex-direction:column;}
        .container {max-width:1200px;margin:2rem auto;padding:0 1rem;}
        header {text-align:center;margin-bottom:2rem;}
        h1 {font-size:2.2rem;}
        .card {background:var(--card-bg);border-radius:12px;padding:1.5rem;margin-bottom:1.5rem;box-shadow:0 4px 12px rgba(0,0,0,0.1);}
        .btn{display:inline-block;padding:0.6rem 1.2rem;border-radius:6px;color:#fff;background:var(--primary);text-decoration:none;transition:transform 0.2s,background 0.2s;}
        .btn:hover{background:#2563eb;transform:translateY(-2px);}
        .btn.accent{background:var(--accent);}
        .btn.accent:hover{background:#b45309;}
        table{width:100%;border-collapse:collapse;}
        th,td{padding:0.8rem;text-align:left;}
        th{background:rgba(0,0,0,0.05);}
        tr:nth-child(even){background:rgba(0,0,0,0.02);}
    </style>
</head>
<body>
    <header>
        <h1>Admin Panel</h1>
    </header>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>
