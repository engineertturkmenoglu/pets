<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giriş — {{ config('app.name', 'PetAI') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    <style>
        :root {
            --bg1: #0f766e;
            --bg2: #134e4a;
            --card: #fff;
            --text: #134e4a;
            --muted: #5f7c78;
            --border: #d1e7e4;
            --accent: #0d9488;
            --accent-hover: #0f766e;
            --error: #b91c1c;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: "Instrument Sans", ui-sans-serif, system-ui, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background: linear-gradient(145deg, var(--bg1) 0%, var(--bg2) 55%, #042f2e 100%);
            color: var(--text);
        }
        .wrap {
            width: 100%;
            max-width: 26rem;
        }
        .brand {
            text-align: center;
            margin-bottom: 1.75rem;
        }
        .brand h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.02em;
        }
        .brand p {
            margin-top: 0.35rem;
            font-size: 0.9rem;
            color: rgba(255,255,255,0.82);
        }
        .card {
            background: var(--card);
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.35);
        }
        label {
            display: block;
            font-size: 0.8125rem;
            font-weight: 600;
            margin-bottom: 0.4rem;
            color: var(--text);
        }
        .field { margin-bottom: 1.1rem; }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 0.65rem 0.85rem;
            border: 1px solid var(--border);
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.2);
        }
        .remember {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: var(--muted);
            margin-bottom: 1.25rem;
        }
        .remember input { width: auto; }
        button[type="submit"] {
            width: 100%;
            padding: 0.75rem 1rem;
            border: none;
            border-radius: 0.5rem;
            background: var(--accent);
            color: #fff;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.15s;
        }
        button[type="submit"]:hover {
            background: var(--accent-hover);
        }
        .error {
            color: var(--error);
            font-size: 0.8125rem;
            margin-top: 0.35rem;
        }
        .hint {
            margin-top: 1.25rem;
            padding-top: 1.25rem;
            border-top: 1px solid #e7f1ef;
            font-size: 0.8125rem;
            color: var(--muted);
            line-height: 1.5;
        }
        .hint code {
            font-size: 0.78rem;
            background: #f0faf8;
            padding: 0.15rem 0.4rem;
            border-radius: 0.25rem;
            color: var(--text);
        }
        .back {
            display: block;
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.875rem;
            color: rgba(255,255,255,0.85);
        }
        .back a { color: #fff; font-weight: 500; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="brand">
            <h1>{{ config('app.name', 'PetAI') }}</h1>
            <p>Hesabınıza giriş yapın</p>
        </div>
        <div class="card">
            <form method="post" action="{{ route('login') }}">
                @csrf
                <div class="field">
                    <label for="email">E-posta</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="field">
                    <label for="password">Şifre</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                </div>
                <label class="remember">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    Beni hatırla
                </label>
                <button type="submit">Giriş yap</button>
            </form>
            <p class="hint">
                Demo hesap: <code>demo@petai.local</code> / <code>Demo1234!</code>
            </p>
        </div>
        <a class="back" href="{{ url('/') }}">← Ana sayfaya dön</a>
    </div>
</body>
</html>
