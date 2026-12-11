<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Wanted Post | ReKeep</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/materials.css') }}">
</head>
<body>

<header class="navbar">
    <div class="container nav-content">
        <a href="/" class="logo"><span class="logo-icon">♻</span> ReKeep</a>
        <nav class="nav-menu">
            <a href="/">Beranda</a>
            <a href="{{ route('materials.index') }}">Material</a>
            <a href="{{ route('wanted-posts.index') }}" class="active">Wanted Posts</a>
        </nav>
        <div class="nav-user">
            <span class="user-name">{{ Auth::user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn-logout">Logout</button>
            </form>
        </div>
    </div>
</header>

<main class="form-page">
    <div class="container">

        <div class="form-heading">
            <a href="{{ route('wanted-posts.index') }}" class="back-link">
                ← Kembali ke Wanted Posts
            </a>
            <span class="eyebrow">REKEEP MARKETPLACE</span>
            <h1>Edit Wanted Post</h1>
            <p>Perbarui informasi kebutuhan material kamu.</p>
        </div>

        <div class="material-form-card">

            <div class="form-card-heading">
                <h2>Informasi Kebutuhan</h2>
            </div>

            @if($errors->any())
                <div class="alert-error">
                    <strong>Periksa kembali data:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('wanted-posts.update', $wantedPost->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="material_name">Nama Material *</label>
                    <input type="text" id="material_name" name="material_name"
                           value="{{ old('material_name', $wantedPost->material_name) }}"
                           required maxlength="150">
                </div>

                <div class="form-group">
                    <label for="category_id">Kategori</label>
                    <select id="category_id" name="category_id">
                        <option value="">Pilih kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $wantedPost->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description" rows="4">{{ old('description', $wantedPost->description) }}</textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="quantity">Jumlah *</label>
                        <input type="number" id="quantity" name="quantity"
                               min="0.01" step="0.01"
                               value="{{ old('quantity', $wantedPost->quantity) }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="unit">Satuan *</label>
                        <select id="unit" name="unit" required>
                            @foreach(['kg','gram','meter','lembar','pcs','liter','buah','pak'] as $unit)
                                <option value="{{ $unit }}"
                                    {{ old('unit', $wantedPost->unit) == $unit ? 'selected' : '' }}>
                                    {{ ucfirst($unit) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="location">Lokasi *</label>
                    <textarea id="location" name="location" rows="2" required>{{ old('location', $wantedPost->location) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="status">Status *</label>
                    <select id="status" name="status" required>
                        @foreach(['active' => 'Aktif', 'fulfilled' => 'Terpenuhi', 'closed' => 'Ditutup'] as $value => $label)
                            <option value="{{ $value }}"
                                {{ old('status', $wantedPost->status) == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-actions">
                    <a href="{{ route('wanted-posts.index') }}" class="btn-cancel">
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
        <a href="/" class="logo footer-logo">♻ ReKeep</a>
        <p>Reuse for a Better Future.</p>
        <span>© {{ date('Y') }} ReKeep</span>
    </div>
</footer>

</body>
</html>
