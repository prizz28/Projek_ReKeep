<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wanted Posts | ReKeep</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/materials.css') }}">

     <style>
        .wanted-container { padding: 50px 0; }
        .wanted-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:25px; }
        .wanted-card { background:white; border:1px solid var(--border); border-radius:15px; padding:22px; }
        .wanted-card h3 { color:var(--dark-green); margin:12px 0; }
        .wanted-card p { font-size:13px; color:var(--muted); margin-bottom:12px; }
        .wanted-actions { display:flex; gap:10px; margin-top:15px; }
        .wanted-actions a { padding:9px 12px; border-radius:8px; background:#E2F4E7; color:var(--green); font-size:12px; font-weight:600; }
        .wanted-actions form button { padding:9px 12px; border-radius:8px; border:0; background:#FFF0F0; color:#D64545; cursor:pointer; }
        .wanted-filter { display:flex; flex-wrap:wrap; gap:10px; margin:25px 0; }
        .wanted-filter input,.wanted-filter select { padding:12px; border:1px solid var(--border); border-radius:8px; }
        .wanted-filter button { padding:12px 18px; background:var(--green); color:white; border:0; border-radius:8px; cursor:pointer; }
        .alert-success { background:#E8F8EE; padding:15px; border-radius:8px; margin-bottom:20px; color:#218348; }
        @media(max-width:768px) { .wanted-grid { grid-template-columns:1fr; } }
    </style>

   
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

<main class="container wanted-container">

    <div class="section-heading">
        <div>
            <span class="eyebrow">REKEEP MARKETPLACE</span>
            <h2>Wanted Posts</h2>
            <p>Temukan kebutuhan material dari pengguna lain.</p>
        </div>

        <a href="{{ route('wanted-posts.create') }}" class="btn-add-material">
            + Buat Wanted Post
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('wanted-posts.index') }}" method="GET" class="wanted-filter">
        <input type="text" name="search" placeholder="Cari material..."
               value="{{ request('search') }}">

        <select name="category_id">
            <option value="">Semua Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit">Cari</button>
        <a href="{{ route('wanted-posts.index') }}">Reset</a>
    </form>

    <div class="wanted-grid">
        @forelse($wantedPosts as $post)
            <div class="wanted-card">

                <span class="category-label">
                    {{ $post->category->name ?? 'Tanpa Kategori' }}
                </span>

                <h3>{{ $post->material_name }}</h3>

                <p>{{ Str::limit($post->description ?? 'Tidak ada deskripsi.', 120) }}</p>

                <p><strong>Jumlah:</strong> {{ $post->quantity }} {{ $post->unit }}</p>

                <p><strong>Lokasi:</strong> {{ $post->location }}</p>

                <p><strong>Pemohon:</strong> {{ $post->user->name ?? 'Pengguna' }}</p>

                <span class="method-free">Status: {{ ucfirst($post->status) }}</span>

                <div class="wanted-actions">
                    <a href="{{ route('wanted-posts.show', $post->id) }}">Detail</a>

                    @if($post->user_id === Auth::id())
                        <a href="{{ route('wanted-posts.edit', $post->id) }}">Edit</a>

                        <form action="{{ route('wanted-posts.destroy', $post->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus wanted post ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    @endif
                </div>

            </div>
        @empty
            <div class="empty-state">
                <div class="empty-icon">♻</div>
                <h3>Belum Ada Wanted Posts</h3>
                <p>Jadilah yang pertama membuat postingan kebutuhan material.</p>
            </div>
        @endforelse
    </div>

    <div class="pagination">
        {{ $wantedPosts->links() }}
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
