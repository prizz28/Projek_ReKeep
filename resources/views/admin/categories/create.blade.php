<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori - ReKeep</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #FAFAF2;
            color: #35443A;
            padding: 35px 30px;
            min-height: 80vh;
        }

        .container {
            max-width: 650px;
            margin: auto;
        }

        .card {
            background: #FFFFFF;
            padding: 30px;
            border: 1px solid #E5EAE3;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(16, 59, 39, 0.08);
        }

        h1 {
            color: #103B27;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #7B897F;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #35443A;
            font-size: 13px;
            font-weight: 600;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #E5EAE3;
            border-radius: 8px;
            background: #FFFFFF;
            color: #35443A;
            font-size: 13px;
            outline: none;
            transition: .2s ease;
        }

        input:focus,
        textarea:focus {
            border-color: #269B55;
            box-shadow: 0 0 0 3px rgba(38, 155, 85, 0.10);
        }

        input::placeholder,
        textarea::placeholder {
            color: #A0AAA2;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .error {
            color: #C0392B;
            font-size: 12px;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s ease;
        }

        .btn-primary {
            background: #269B55;
            color: #FFFFFF;
        }

        .btn-primary:hover {
            background: #103B27;
        }

        .btn-secondary {
            background: #E5EAE3;
            color: #35443A;
        }

        .btn-secondary:hover {
            background: #D5DED5;
        }

        @media (max-width: 500px) {
            body {
                padding: 20px 15px;
            }

            .card {
                padding: 22px 18px;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="card">

            <h1>Tambah Kategori</h1>

            <p class="subtitle">
                Tambahkan kategori material baru ke ReKeep.
            </p>

            <form action="{{ route('admin.categories.store') }}" method="POST">

                @csrf

                <div class="form-group">
                    <label for="name">Nama Kategori</label>

                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Kain"
                        maxlength="100" required>

                    @error('name')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi</label>

                    <textarea id="description" name="description"
                        placeholder="Masukkan deskripsi kategori...">{{ old('description') }}</textarea>

                    @error('description')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="actions">

                    <button type="submit" class="btn btn-primary">
                        Simpan Kategori
                    </button>

                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>

    </div>
    
@include('partials.footer')

</body>

</html>