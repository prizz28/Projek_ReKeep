<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ajukan Permintaan | ReKeep</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/materials.css') }}">
    <link rel="stylesheet" href="{{ asset('css/material-requests.css') }}">
</head>
<body>

<header class="navbar">
    <div class="container">
        <a href="/" class="logo">ReKeep</a>

        <nav class="nav-menu">
            <a href="/">Beranda</a>
            <a href="{{ route('materials.index') }}">Material</a>
            <a href="{{ route('wanted-posts.index') }}">Wanted Posts</a>
            <a href="{{ route('requests.history') }}" class="active">
                Permintaan
            </a>
        </nav>

        <div class="nav-auth">
            @auth
                <span>{{ auth()->user()->name }}</span>
            @endauth
        </div>
    </div>
</header>

<main class="request-page">
    <div class="container">

        <div class="request-heading">
            <h1>Ajukan Permintaan Material</h1>
            <p>
                Isi formulir berikut untuk mengajukan permintaan kepada pemilik material.
            </p>
        </div>

        @if ($errors->any())
            <div class="request-alert request-alert-error">
                <strong>Pengajuan gagal!</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="request-card">

            <div class="request-material-info">
                @if ($material->image)
                    <img
                        src="{{ asset('storage/' . $material->image) }}"
                        alt="{{ $material->name }}"
                    >
                @else
                    <div class="request-material-placeholder">
                        ♻
                    </div>
                @endif

                <div class="request-material-detail">
                    <h2>{{ $material->name }}</h2>

                    <p>
                        Kategori:
                        {{ $material->category->name ?? '-' }}
                    </p>

                    <p>
                        Pemilik:
                        {{ $material->user->name ?? '-' }}
                    </p>

                    <p>
                        Lokasi:
                        {{ $material->location ?? '-' }}
                    </p>

                    <span class="request-stock">
                        Stok tersedia:
                        {{ rtrim(rtrim(number_format($material->quantity, 2, ',', '.'), '0'), ',') }}
                        {{ $material->unit }}
                    </span>
                </div>
            </div>

            <form
                action="{{ route('requests.store', $material->id) }}"
                method="POST"
            >
                @csrf

                <div class="request-form-group">
                    <label for="quantity">Jumlah yang Diminta</label>

                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        min="0.01"
                        max="{{ $material->quantity }}"
                        step="0.01"
                        value="{{ old('quantity') }}"
                        placeholder="Masukkan jumlah material"
                        required
                    >

                    <small>
                        Maksimal {{ $material->quantity }} {{ $material->unit }}
                        sesuai stok yang tersedia.
                    </small>
                </div>

                <div class="request-form-group">
                    <label for="message">Pesan untuk Pemilik (Opsional)</label>

                    <textarea
                        id="message"
                        name="message"
                        rows="4"
                        maxlength="1000"
                        placeholder="Tuliskan pesan atau keterangan tambahan..."
                    >{{ old('message') }}</textarea>
                </div>

                <div class="request-actions">
                    <a
                        href="{{ route('materials.show', $material->id) }}"
                        class="btn-request-cancel"
                    >
                        Batal
                    </a>

                    <button type="submit" class="btn-request-submit">
                        Kirim Permintaan
                    </button>
                </div>
            </form>

        </div>
    </div>
</main>

</body>
</html>
