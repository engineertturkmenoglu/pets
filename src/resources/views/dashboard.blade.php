<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel — {{ config('app.name', 'PetAI') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: "Instrument Sans", ui-sans-serif, system-ui, sans-serif;
            min-height: 100vh;
            background: linear-gradient(145deg, #0f766e 0%, #134e4a 100%);
            color: #134e4a;
        }
        header {
            background: rgba(255,255,255,0.95);
            border-bottom: 1px solid #d1e7e4;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem;
        }
        header strong { font-size: 1.1rem; }
        header span { color: #5f7c78; font-size: 0.9rem; }
        main {
            max-width: 56rem;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }
        .welcome {
            background: #fff;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
            margin-bottom: 2rem;
        }
        .welcome h1 { font-size: 1.75rem; margin-bottom: 0.5rem; color: #134e4a; }
        .welcome p { color: #5f7c78; }
        .grid { display: grid; gap: 1.25rem; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); }
        .card {
            background: #fff;
            border-radius: 1rem;
            padding: 1.75rem;
            box-shadow: 0 10px 30px -5px rgba(0,0,0,0.2);
            border: 2px solid transparent;
            transition: all 0.2s;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .card:hover { transform: translateY(-2px); box-shadow: 0 20px 40px -10px rgba(0,0,0,0.3); }
        .card.teal { border-color: #14b8a6; background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%); }
        .card.teal:hover { border-color: #0d9488; }
        .card.purple { border-color: #a78bfa; background: linear-gradient(135deg, #faf5ff 0%, #ede9fe 100%); opacity: 0.7; }
        .card.amber { border-color: #fbbf24; background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); opacity: 0.7; }
        .card .icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3rem;
            height: 3rem;
            border-radius: 0.75rem;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        .card.teal .icon { background: #14b8a6; color: #fff; }
        .card.purple .icon { background: #a78bfa; color: #fff; }
        .card.amber .icon { background: #fbbf24; color: #fff; }
        .card h2 { font-size: 1.15rem; margin-bottom: 0.5rem; color: #134e4a; font-weight: 700; }
        .card p { color: #5f7c78; font-size: 0.9rem; line-height: 1.5; }
        .card .arrow { margin-top: 0.75rem; color: #0d9488; font-weight: 600; font-size: 0.9rem; }
        .card.teal .arrow::after { content: ' →'; }
        .soon { margin-top: 0.75rem; font-size: 0.8rem; color: #94a3b8; font-style: italic; }
        form { display: inline; }
        button.logout {
            padding: 0.5rem 1rem;
            border: 1px solid #d1e7e4;
            border-radius: 0.5rem;
            background: #fff;
            font-weight: 600;
            color: #134e4a;
            cursor: pointer;
            font-size: 0.9rem;
        }
        button.logout:hover { background: #f0faf8; }
        a.home { color: #0d9488; font-weight: 600; text-decoration: none; font-size: 0.9rem; }
        a.home:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <header>
        <div>
            <strong>{{ config('app.name', 'PetAI') }}</strong>
            <span> — Oturum açık</span>
        </div>
        <div style="display: flex; align-items: center; gap: 1rem;">
            <span style="font-size: 0.9rem;">{{ Auth::user()->name }} &lt;{{ Auth::user()->email }}&gt;</span>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout">Çıkış</button>
            </form>
        </div>
    </header>
    <main>
        <div class="welcome">
            <h1>Hoş geldin, {{ Auth::user()->name }}! 👋</h1>
            <p>Evcil hayvanlarını yönetmek için aşağıdaki seçenekleri kullanabilirsin.</p>
        </div>

        <div class="grid">
            <a href="{{ url('/app') }}" class="card teal">
                <div class="icon">🐾</div>
                <h2>PetAI Uygulaması</h2>
                <p>Evcil hayvanlarını ekle, düzenle. AI ile sohbet et, aşı takvimine göz at.</p>
                <div class="arrow">Uygulamayı aç</div>
            </a>

            <div class="card purple">
                <div class="icon">💬</div>
                <h2>AI Sohbet</h2>
                <p>Evcil hayvanın hakkında sorular sor, öneriler al.</p>
                <div class="soon">Yakında eklenecek</div>
            </div>

            <div class="card amber">
                <div class="icon">💉</div>
                <h2>Aşı takvimi</h2>
                <p>Hatırlatıcılar, veteriner bilgileri ve randevular.</p>
                <div class="soon">Yakında eklenecek</div>
            </div>
        </div>

        <div style="margin-top: 2rem; text-align: center;">
            <a class="home" href="{{ url('/') }}">← Ana sayfaya dön</a>
        </div>
    </main>
</body>
</html>
