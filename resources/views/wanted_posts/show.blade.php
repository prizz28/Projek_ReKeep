<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Wanted Post | ReKeep</title>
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
            <h1>{{ $wantedPost->material_name }}</h1>
            <p>Detail informasi kebutuhan material.</p>
        </div>

        <div class="material-form-card">

            <div class="form-card-heading">
                <h2>Informasi Kebutuhan</h2>
            </div>

            <div class="form-group">
                <label>Nama Material</label>
                <p>{{ $wantedPost->material_name }}</p>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <p>{{ $wantedPost->category->name ?? 'Tanpa Kategori' }}</p>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <p>{{ $wantedPost->description ?? 'Tidak ada deskripsi.' }}</p>
            </div>

            <div class="form-group">
                <label>Jumlah</label>
                <p>{{ $wantedPost->quantity }} {{ $wantedPost->unit }}</p>
            </div>

            <div class="form-group">
                <label>Lokasi</label>
                <p>{{ $wantedPost->location }}</p>
            </div>

            <div class="form-group">
                <label>Pemohon</label>
                <p>{{ $wantedPost->user->name ?? 'Pengguna' }}</p>
            </div>

            <div class="form-group">
                <label>Status</label>
                <p>{{ ucfirst($wantedPost->status) }}</p>
            </div>

            <div class="form-actions">
                <a href="{{ route('wanted-posts.index') }}" class="btn-cancel">
                    Kembali
                </a>

                @if($wantedPost->user_id === Auth::id())
                    <a href="{{ route('wanted-posts.edit', $wantedPost->id) }}"
                       class="btn-submit">
                        Edit Wanted Post
                    </a>
                @endif
            </div>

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
