<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArenaHub - Torneios de E-Sports</title>
    <style>
        body { font-family: Arial, sans-serif; background: #0f172a; color: 
#f8fafc; margin: 0; padding: 0; }
        header { background: #1e293b; padding: 16px 32px; border-bottom: 2px solid 
#38bdf8; display: flex; justify-content: space-between; }
        header a { color: #38bdf8; text-decoration: none; font-weight: bold; 
margin-left: 16px; }
        main { max-width: 960px; margin: 32px auto; padding: 0 16px; }
        .card { background: #1e293b; padding: 20px; border-radius: 8px; margin
bottom: 16px; border: 1px solid #334155; }
        .alert-success { background: #065f46; padding: 12px; border-radius: 6px; 
margin-bottom: 16px; }
        .alert-error { background: #991b1b; padding: 12px; border-radius: 6px; 
margin-bottom: 16px; }
        input, select, button { padding: 10px; margin-top: 6px; margin-bottom: 
12px; width: 100%; box-sizing: border-box; }
        button { background: #38bdf8; color: #0f172a; font-weight: bold; border: 
none; cursor: pointer; }
    </style>
</head>
<body>
    <header>
        <strong>ArenaHub E-Sports</strong>
        <nav>
            <a href="{{ route('tournaments.index') }}">Torneios</a>
            <a href="{{ route('tournaments.create') }}">Criar Torneio</a>
        </nav>
    </header>
    <main>
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>