<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Material | ReKeep</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/materials.css') }}">
</head>
<body>

<header class="navbar">
    <div class="container nav-content">

        <a href="/" class="logo">
            <span class="logo-icon">♻</span>
            ReKeep
        </a>

        <nav class="nav-menu">
            <a href="/">Beranda</a>
            <a href="{{ route('materials.index') }}" class="active">
                Material
            </a>
            <a href="#">Wanted Posts</a>
        </nav>

        <div class="nav-user">
            <span class="user-name">{{ Auth::user()->name }}</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    Logout
                </button>
            </form>
        </div>

    </div>
</header>

<main class="form-page">

    <div class="container">

        <div class="form-heading">

            <a href="{{ route('materials.index') }}" class="back-link">
                ← Kembali ke Material
            </a>

            <span class="eyebrow">REKEEP MARKETPLACE</span>

            <h1>Edit Material</h1>

            <p>
                Perbarui informasi material yang kamu tawarkan.
            </p>

        </div>

        <div class="material-form-card">

            <div class="form-card-heading">
                <h2>Informasi Material</h2>

                <p>
                    Edit informasi material sesuai kondisi terbaru.
                </p>
            </div>

            @if ($errors->any())

                <div class="alert-error">

                    <strong>Periksa kembali data yang kamu masukkan:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif

            <form action="{{ route('materials.update', $material->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="form-group">

                    <label for="name">Nama Material *</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $material->name) }}"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="category_id">Kategori Material *</label>

                    <select id="category_id"
                            name="category_id"
                            required>

                        <option value="">
                            Pilih kategori
                        </option>

                        @foreach($categories as $category)

                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id', $material->category_id) == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="form-group">

                    <label for="description">
                        Deskripsi Material
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                    >{{ old('description', $material->description) }}</textarea>

                </div>

                <div class="form-group">

                    <label for="image">
                        Foto Material
                    </label>

                    @if($material->image)

                        <div style="margin-bottom: 12px;">

                            <img
                                src="{{ asset('storage/' . $material->image) }}"
                                alt="{{ $material->name }}"
                                style="width: 180px; height: 140px; object-fit: cover; border-radius: 10px;"
                            >

                            <p style="font-size: 12px; color: #777; margin-top: 5px;">
                                Foto saat ini. Upload foto baru jika ingin mengganti.
                            </p>

                        </div>

                    @endif

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <small>
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>

                </div>

                <div class="form-row">

                    <div class="form-group">

                        <label for="quantity">Jumlah *</label>

                        <input
                            type="number"
                            id="quantity"
                            name="quantity"
                            min="0.01"
                            step="0.01"
                            value="{{ old('quantity', $material->quantity) }}"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label for="unit">Satuan *</label>

                        <select id="unit" name="unit" required>

                            @foreach(['kg', 'gram', 'meter', 'lembar', 'pcs', 'liter', 'buah', 'pak'] as $unit)

                                <option
                                    value="{{ $unit }}"
                                    {{ old('unit', $material->unit) == $unit ? 'selected' : '' }}
                                >
                                    {{ ucfirst($unit) }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>

                <div class="form-group">

                    <label for="condition">
                        Kondisi Material *
                    </label>

                    <select id="condition"
                            name="condition"
                            required>

                        <option value="good"
                            {{ old('condition', $material->condition) == 'good' ? 'selected' : '' }}>
                            Baik
                        </option>

                        <option value="fair"
                            {{ old('condition', $material->condition) == 'fair' ? 'selected' : '' }}>
                            Cukup Baik
                        </option>

                        <option value="poor"
                            {{ old('condition', $material->condition) == 'poor' ? 'selected' : '' }}>
                            Kurang Baik
                        </option>

                    </select>

                </div>

                <div class="form-group">

                    <label for="location">
                        Lokasi Material *
                    </label>

                    <textarea
                        id="location"
                        name="location"
                        rows="2"
                        required
                    >{{ old('location', $material->location) }}</textarea>

                </div>

                <div class="form-group">

                    <label for="method">
                        Metode Pemanfaatan *
                    </label>

                    <select id="method" name="method" required>

                        <option value="free"
                            {{ old('method', $material->method) == 'free' ? 'selected' : '' }}>
                            Gratis
                        </option>

                        <option value="barter"
                            {{ old('method', $material->method) == 'barter' ? 'selected' : '' }}>
                            Barter
                        </option>

                        <option value="paid"
                            {{ old('method', $material->method) == 'paid' ? 'selected' : '' }}>
                            Berbayar
                        </option>

                    </select>

                </div>

                <div class="form-group" id="price-group">

                    <label for="price">
                        Harga (Rp)
                    </label>

                    <input
                        type="number"
                        id="price"
                        name="price"
                        min="1"
                        step="1"
                        value="{{ old('price', $material->price) }}"
                    >

                </div>

                <div class="form-group" id="barter-group">

                    <label for="barter_description">
                        Keterangan Barter
                    </label>

                    <textarea
                        id="barter_description"
                        name="barter_description"
                        rows="3"
                    >{{ old('barter_description', $material->barter_description) }}</textarea>

                </div>

                <div class="form-actions">

                    <a href="{{ route('materials.index') }}"
                       class="btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-submit">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</main>

<footer class="footer">

    <div class="container footer-content">

        <a href="/" class="logo footer-logo">
            <span class="logo-icon">♻</span>
            ReKeep
        </a>

        <p>
            Reuse for a Better Future.
        </p>

        <span>© {{ date('Y') }} ReKeep</span>

    </div>

</footer>

<script src="{{ asset('js/material-form.js') }}"></script>

</body>
</html>
