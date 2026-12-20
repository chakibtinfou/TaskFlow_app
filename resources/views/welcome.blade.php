<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TaskFlow</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: system-ui, -apple-system, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            display: flex;
            flex-direction: column;
        }
        header {
            padding: 18px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
            background: #fff;
        }
        .brand { font-weight: 800; font-size: 19px; text-decoration: none; color: #0f172a; }
        .nav { display: flex; gap: 10px; }
        main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .box {
            width: 100%;
            max-width: 780px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 40px 36px;
        }
        h1 { margin: 0 0 12px; font-size: 34px; line-height: 1.2; }
        p { margin: 0 0 24px; color: #475569; font-size: 16px; line-height: 1.6; max-width: 600px; }
        .actions { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn {
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
        }
        .primary { background: #0f172a; color: #fff; }
        .secondary { background: #fff; color: #0f172a; border: 1px solid #cbd5e1; }
        .tag{
            text-align:center;
            font-size:50px;
            padding-bottom:15px;
        }
    </style>
</head>
<body>
    <header>
        <a href="/" class="brand">TaskFlow</a>
        <div class="nav">
            <a href="{{ route('login') }}" class="btn secondary">Log in</a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn primary">Register</a>
            @endif
        </div>
    </header>

    <main>
        <div class="box">
            <h1 class="tag">TASKFLOW</h1>
            <h1>Projects, tasks, and comments in one place.</h1>
            <p>
                Organize your projects, set task priorities and due dates, filter what matters,
                and collaborate through comments.
            </p>
            <div class="actions">
                <a href="{{ route('login') }}" class="btn primary">Log in</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn secondary">Create account</a>
                @endif
            </div>
        </div>
    </main>
</body>
</html>
