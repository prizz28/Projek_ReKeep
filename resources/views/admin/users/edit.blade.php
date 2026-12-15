<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Pengguna - ReKeep</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body.admin-page {
            margin: 0;
            padding: 30px 0 0;
            font-family: Arial, sans-serif;
            background: #f3f7f4;
            color: #263c32;
        }

        .container {
            max-width: 650px;
            margin: 30px auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            border: 1px solid #e2ebe5;
        }

        h1 {
            margin-top: 0;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce5df;
            border-radius: 8px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button,
        .back {
            padding: 11px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        button {
            background: #287b50;
            color: white;
        }

        .back {
            background: #edf2ee;
            color: #344b3d;
        }

        .error {
            color: #c03939;
            font-size: 13px;
            margin-top: 5px;
        }

        /* FOOTER ADMIN */
        body.admin-page footer.footer.footer-admin {
            display: block;
            width: 100%;
            min-height: auto;
            margin: 30px 0 0;
            padding: 40px 0;
            background-color: #103B27 !important;
            color: #FFFFFF;
            box-sizing: border-box;
        }

        body.admin-page footer.footer.footer-admin .footer-content {
            width: 90%;
            max-width: 1180px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        body.admin-page footer.footer.footer-admin .footer-logo {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0;
            color: #FFFFFF !important;
            font-size: 25px;
            font-weight: 700;
            text-decoration: none;
        }

        body.admin-page footer.footer.footer-admin .footer-logo .logo-icon {
            color: #269B55 !important;
            font-size: 30px;
        }

        body.admin-page footer.footer.footer-admin .footer-content p {
            margin: 0;
            color: #D2E5D7 !important;
            font-size: 12px;
            line-height: 1.6;
        }

        body.admin-page footer.footer.footer-admin .footer-content > span {
            color: #B9D1BF !important;
            font-size: 10px;
        }

        @media (max-width: 768px) {
            body.admin-page footer.footer.footer-admin .footer-content {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body class="admin-page">

    <div class="container">

        <div class="card">

            <h1>Edit Pengguna</h1>

            <p>Perbarui informasi akun pengguna ReKeep.</p>

            <form action="{{ route('admin.users.update', $user) }}" method="POST">

                @csrf
                @method('PUT')

                <label>Nama Lengkap</label>

                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror


                <label>Email</label>

                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>

                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror


                <label>Nomor HP</label>

                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}">

                @error('phone')
                    <div class="error">{{ $message }}</div>
                @enderror


                <label>Alamat</label>

                <textarea name="address" rows="4">{{ old('address', $user->address) }}</textarea>

                @error('address')
                    <div class="error">{{ $message }}</div>
                @enderror


                <div class="buttons">

                    <button type="submit">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.users.index') }}" class="back">
                        Kembali
                    </a>

                </div>

            </form>

        </div>

    </div>

@include('partials.footer')

</body>

</html>