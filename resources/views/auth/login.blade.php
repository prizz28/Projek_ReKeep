<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ReKeep</title>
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
            align-items: center;
            justify-content: center;
            background: #F4F5FA;
            padding: 20px;
        }

        .card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .07);
        }

        h1 {
            color: #252B48;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            color: #252B48;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 9px;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 22px;
            border: none;
            border-radius: 9px;
            background: #6C63FF;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .link {
            text-align: center;
            margin-top: 20px;
            color: #555;
        }

        a {
            color: #6C63FF;
            text-decoration: none;
        }

        .error {
            color: #d33;
            font-size: 13px;
            margin-top: 5px;
        }

        .success {
            background: #e5f8ed;
            color: #247548;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <div class="card">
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

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>

            <label>
                <input type="checkbox" name="remember" value="1" style="width:auto;">
                Ingat saya
            </label>

            <button type="submit">Masuk</button>
        </form>

        <p class="link">
            Belum punya akun?
            <a href="{{ url('/register') }}">Daftar sekarang</a>
        </p>
    </div>
    
@include('partials.footer')

</body>

</html>