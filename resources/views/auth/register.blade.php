<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - ReKeep</title>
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
            justify-content: center;
            align-items: center;
            background: #F4F5FA;
            padding: 20px;
        }

        .card {
            width: 100%;
            max-width: 460px;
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
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin: 13px 0 7px;
            color: #252B48;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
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
            margin-bottom: 10px;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <div class="card">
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

            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required>

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>

            <label>Nomor Telepon</label>
            <input type="text" name="phone" value="{{ old('phone') }}">

            <label>Alamat</label>
            <textarea name="address" rows="3">{{ old('address') }}</textarea>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required>

            <button type="submit">Daftar Sekarang</button>
        </form>

        <p class="link">
            Sudah punya akun?
            <a href="{{ url('/login') }}">Masuk</a>
        </p>
    </div>

@include('partials.footer')

</body>

</html>