
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - ReKeep</title>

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
            max-width: 480px;
            background: var(--white);
            padding: 38px;
            border-radius: 16px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }

        .brand {
            text-align: center;
            margin-bottom: 25px;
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
            font-size: 24px;
            margin-bottom: 8px;
            text-align: center;
        }

        .subtitle {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 22px;
            text-align: center;
        }

        label {
            display: block;
            margin: 14px 0 7px;
            color: var(--text);
            font-size: 14px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 9px;
            outline: none;
            font-size: 14px;
            background: var(--white);
            color: var(--text);
            transition: 0.2s;
        }

        input:focus,
        textarea:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(38, 155, 85, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 85px;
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
            margin-bottom: 15px;
            padding: 10px 12px;
            background: #FDECEC;
            border-radius: 8px;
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

            <h1>Bergabung dengan ReKeep</h1>
            <p class="subtitle">Buat akun dan mulai manfaatkan material.</p>

            @if($errors->any())
                <div class="error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ url('/register') }}" method="POST">
                @csrf

                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >

                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                >

                <label for="phone">Nomor Telepon</label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="Masukkan nomor telepon"
                >

                <label for="address">Alamat</label>
                <textarea
                    id="address"
                    name="address"
                    rows="3"
                    placeholder="Masukkan alamat lengkap"
                >{{ old('address') }}</textarea>

                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Buat password"
                    required
                >

                <label for="password_confirmation">Konfirmasi Password</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    required
                >

                <button type="submit">Daftar Sekarang</button>
            </form>

            <p class="link">
                Sudah punya akun?
                <a href="{{ url('/login') }}">Masuk</a>
            </p>

        </div>
    </main>

    @include('partials.footer')

</body>

</html>
