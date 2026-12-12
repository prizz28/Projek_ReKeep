
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ReKeep</title>

    <link rel="stylesheet" href="{{ asset('css/materials.css') }}">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--cream);
        }

        .auth-main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .card {
            width: 100%;
            max-width: 430px;
            background: var(--white);
            padding: 38px;
            border-radius: 16px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-logo {
            color: var(--green);
            font-size: 32px;
            font-weight: bold;
        }

        .brand-name {
            color: var(--dark-green);
            font-size: 23px;
            font-weight: bold;
        }

        h1 {
            color: var(--dark-green);
            font-size: 25px;
            margin-bottom: 8px;
            text-align: center;
        }

        .subtitle {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 25px;
            text-align: center;
        }

        label {
            display: block;
            margin: 16px 0 7px;
            color: var(--text);
            font-size: 14px;
            font-weight: bold;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid var(--border);
            border-radius: 9px;
            outline: none;
            font-size: 14px;
            background: var(--white);
            color: var(--text);
            transition: 0.2s;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(38, 155, 85, 0.1);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 16px;
            font-size: 13px;
            font-weight: normal;
            color: var(--text);
        }

        .remember input {
            accent-color: var(--green);
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 23px;
            border: none;
            border-radius: 9px;
            background: var(--green);
            color: var(--white);
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: var(--dark-green);
        }

        .link {
            text-align: center;
            margin-top: 22px;
            color: var(--muted);
            font-size: 13px;
        }

        a {
            color: var(--green);
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            color: var(--dark-green);
        }

        .error {
            color: #C0392B;
            font-size: 13px;
            margin-bottom: 15px;
            padding: 10px 12px;
            background: #FDECEC;
            border-radius: 8px;
        }

        .success {
            background: #E5F8ED;
            color: #247548;
            padding: 11px 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        @media (max-width: 480px) {
            .card {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body>

    <main class="auth-main">
        <div class="card">

            <div class="brand">
                <div class="brand-logo">♻</div>
                <div class="brand-name">ReKeep</div>
            </div>

            <h1>Selamat Datang!</h1>
            <p class="subtitle">Masuk ke akun ReKeep kamu.</p>

            @if(session('success'))
                <div class="success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf

                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                >

                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >

                <label class="remember">
                    <input type="checkbox" name="remember" value="1">
                    Ingat saya
                </label>

                <button type="submit">Masuk</button>
            </form>

            <p class="link">
                Belum punya akun?
                <a href="{{ url('/register') }}">Daftar sekarang</a>
            </p>

        </div>
    </main>

    @include('partials.footer')

</body>

</html>
