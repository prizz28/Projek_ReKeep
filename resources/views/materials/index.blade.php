<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Material | ReKeep</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/materials.css') }}">
</head>
<body>

@include('partials.navbar')

<main>

    {{-- HERO SECTION --}}
    <section class="hero" data-aos="fade-up">
        <div class="container hero-content">

            <div class="hero-text">

                <span class="eyebrow">
                    REUSE • RECYCLE • REKEEP
                </span>

                <h1>
                    Temukan Material,<br>
                    <span>Berikan Kehidupan Baru.</span>
                </h1>

                <p>
                    Temukan material yang masih bisa dimanfaatkan.
                    Bersama ReKeep, ubah material tidak terpakai
                    menjadi sesuatu yang bernilai.
                </p>

                <a href="#material-list" class="btn-primary">
                    Jelajahi Material
                </a>

            </div>

            <div class="hero-illustration">

                <div class="hero-circle">
                    <span>♻</span>
                </div>

                <div class="floating-card">
                    <strong>Reuse Materials</strong>
                    <small>Small action, big impact.</small>
                </div>

            </div>

        </div>
    </section>

    {{-- MATERIAL SECTION --}}
    <section class="material-section" id="material-list">

        <div class="container">

            {{-- NOTIFIKASI BERHASIL --}}
            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- NOTIFIKASI ERROR --}}
            @if(session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            {{-- SECTION HEADING --}}
            <div class="section-heading">

                <div>
                    <span class="eyebrow">
                        MATERIAL MARKETPLACE
                    </span>

                    <h2>Material Tersedia</h2>

                    <p>
                        Temukan material yang sesuai dengan kebutuhanmu.
                    </p>
                </div>

                {{-- Tombol tambah material --}}
                <div class="material-heading-actions">

                    <div class="material-count">
                        {{ $materials->total() }} Material
                    </div>

                    <a href="{{ route('materials.create') }}"
                       class="btn-add-material">
                        + Tambah Material
                    </a>

                </div>

            </div>

            {{-- FORM PENCARIAN DAN FILTER --}}
            <form action="{{ route('materials.index') }}#material-list"
                  method="GET"
                  class="filter-form">

                <div class="search-box">

                    <span>⌕</span>

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari nama material..."
                        value="{{ request('search') }}"
                    >

                </div>

                <select name="category_id">

                    <option value="">
                        Semua Kategori
                    </option>

                    @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            {{ request('category_id') == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>

                    @endforeach

                </select>

                <input
                    type="text"
                    name="location"
                    placeholder="Cari lokasi..."
                    value="{{ request('location') }}"
                >

                <select name="method">

                    <option value="">
                        Semua Metode
                    </option>

                    <option value="free"
                        {{ request('method') == 'free' ? 'selected' : '' }}>
                        Gratis
                    </option>

                    <option value="barter"
                        {{ request('method') == 'barter' ? 'selected' : '' }}>
                        Barter
                    </option>

                    <option value="paid"
                        {{ request('method') == 'paid' ? 'selected' : '' }}>
                        Berbayar
                    </option>

                </select>

                <button type="submit" class="btn-filter">
                    Cari
                </button>

                <a href="{{ route('materials.index') }}"
                   class="btn-reset">
                    Reset
                </a>

            </form>

            {{-- DAFTAR MATERIAL --}}
            <div class="material-grid">

                @forelse($materials as $material)

                    <article class="material-card" data-aos="zoom-in">

                        {{-- FOTO MATERIAL --}}
                        <div class="material-image">

                            @if($material->image)

                                <img
                                    src="{{ asset('storage/' . $material->image) }}"
                                    alt="{{ $material->name }}"
                                >

                            @else

                                <div class="no-image">
                                    <span>♻</span>
                                    <small>ReKeep Material</small>
                                </div>

                            @endif

                            <span class="status-badge">
                                Tersedia
                            </span>

                        </div>

                        {{-- INFORMASI MATERIAL --}}
                        <div class="material-info">

                            <span class="category-label">
                                {{ $material->category->name ?? 'Tanpa Kategori' }}
                            </span>

                            <h3>
                                {{ $material->name }}
                            </h3>

                            <p class="material-description">
                                {{ Str::limit(
                                    $material->description ?? 'Tidak ada deskripsi material.',
                                    90
                                ) }}
                            </p>

                            {{-- JUMLAH DAN LOKASI --}}
                            <div class="material-meta">

                                <span>
                                    📦 {{ rtrim(rtrim(number_format((float) $material->quantity, 2, '.', ''), '0'), '.') }}
                                    {{ $material->unit }}
                                </span>

                                <span>
                                    📍 {{ $material->location }}
                                </span>

                            </div>

                            {{-- KONDISI --}}
                            <div class="material-condition">

                                Kondisi:

                                <strong>
                                    {{ match(strtolower($material->condition ?? '')) {
                                        'good' => 'Baik',
                                        'fair' => 'Cukup Baik',
                                        'poor' => 'Kurang Baik',
                                        default => ucfirst($material->condition ?? '-'),
                                    } }}
                                </strong>

                            </div>

                            {{-- HARGA DAN METODE --}}
                            <div class="material-footer">

                                <div class="material-price">

                                    @if($material->method == 'free')

                                        <span class="method-free">
                                            GRATIS
                                        </span>

                                    @elseif($material->method == 'barter')

                                        <span class="method-barter">
                                            BARTER
                                        </span>

                                    @elseif($material->method == 'paid')

                                        <strong>
                                            Rp{{ number_format(
                                                $material->price ?? 0,
                                                0,
                                                ',',
                                                '.'
                                            ) }}
                                        </strong>

                                    @endif

                                </div>

                                {{-- TOMBOL LIHAT DETAIL --}}
                                <a
                                    href="{{ route('materials.show', $material->id) }}"
                                    class="btn-detail"
                                >
                                    Lihat Detail →
                                </a>

                            </div>

                            {{-- PEMILIK --}}
                            <div class="owner-info">

                                Pemilik:
                                {{ $material->user->name ?? 'Pengguna' }}

                            </div>

                            {{-- TOMBOL EDIT DAN HAPUS --}}
                            @auth
                                @if($material->user_id == Auth::id())

                                    <div class="material-owner-actions">

                                        {{-- EDIT MATERIAL --}}
                                        <a
                                            href="{{ route('materials.edit', $material->id) }}"
                                            class="btn-edit-material"
                                        >
                                            ✏ Edit
                                        </a>

                                        {{-- HAPUS MATERIAL --}}
                                        <form
                                            action="{{ route('materials.destroy', $material->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus material ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn-delete-material"
                                            >
                                                🗑 Hapus
                                            </button>

                                        </form>

                                    </div>

                                @endif
                            @endauth

                        </div>

                    </article>

                @empty

                    {{-- JIKA MATERIAL KOSONG --}}
                    <div class="empty-state">

                        <div class="empty-icon">
                            ♻
                        </div>

                        <h3>Material tidak ditemukan</h3>

                        <p>
                            Belum ada material yang sesuai dengan pencarianmu.
                            Coba gunakan kata kunci atau filter lainnya.
                        </p>

                        <a href="{{ route('materials.create') }}"
                        class="btn-add-material">
                            + Tambah Material
                        </a>

                    </div>

                @endforelse

            </div>

            {{-- PAGINATION --}}
            <div class="pagination">
                {{ $materials->links() }}
            </div>

        </div>

    </section>

</main>

@include('partials.footer')

</body>
</html>