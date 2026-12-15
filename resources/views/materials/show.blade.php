<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Material | ReKeep</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/materials.css') }}">
    <link rel="stylesheet" href="{{ asset('css/material-detail.css') }}">
</head>

<body>

@include('partials.navbar')

<main class="detail-section">

    <div class="container">

        {{-- Tombol kembali --}}
        <a href="{{ route('materials.index') }}" class="back-link">
            ← Kembali ke Material
        </a>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="detail-card">

            {{-- FOTO MATERIAL --}}
            <div class="detail-image">

                @if($material->image)

                    <img
                        src="{{ asset('storage/' . $material->image) }}"
                        alt="{{ $material->name }}"
                    >

                @else

                    <div class="detail-no-image">
                        <span>♻</span>
                        <p>ReKeep Material</p>
                    </div>

                @endif

            </div>

            {{-- INFORMASI MATERIAL --}}
            <div class="detail-content">

                <span class="detail-category">
                    {{ $material->category->name ?? 'Tanpa Kategori' }}
                </span>

                <h1>{{ $material->name }}</h1>

                <span class="detail-status">
                    {{ $material->status == 'available' ? 'Tersedia' : ucfirst($material->status) }}
                </span>

                {{-- METODE PEMANFAATAN --}}
                <div class="detail-price">

                    @if($material->method == 'free')

                        <span class="method-free">
                            GRATIS
                        </span>

                    @elseif($material->method == 'barter')

                        <span class="method-barter">
                            BARTER / TUKAR MATERIAL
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

                {{-- DESKRIPSI --}}
                <div class="detail-description">

                    <h3>Deskripsi Material</h3>

                    <p>
                        {{ $material->description ?? 'Tidak ada deskripsi material.' }}
                    </p>

                </div>

                {{-- INFORMASI MATERIAL --}}
                <div class="detail-information">

                    <div class="information-item">
                        <span>Jumlah Material</span>

                        <strong>
                            {{ rtrim(rtrim(number_format((float) $material->quantity, 2, '.', ''), '0'), '.') }}
                            {{ $material->unit }}
                        </strong>
                    </div>

                    <div class="information-item">
                        <span>Kondisi</span>

                        <strong>
                            {{ ucfirst($material->condition) }}
                        </strong>
                    </div>

                    <div class="information-item">
                        <span>Lokasi</span>

                        <strong>
                            📍 {{ $material->location }}
                        </strong>
                    </div>

                    {{-- DESKRIPSI BARTER --}}
                    @if($material->method == 'barter')

                        <div class="information-item">
                            <span>Material yang Diinginkan untuk Ditukar</span>

                            <strong>
                                {{ $material->barter_description ?? 'Pemilik terbuka untuk pertukaran material.' }}
                            </strong>
                        </div>

                    @endif

                </div>

                {{-- INFORMASI PEMILIK --}}
                <div class="detail-owner">

                    <div class="owner-avatar">
                        {{ strtoupper(substr($material->user->name ?? 'U', 0, 1)) }}
                    </div>

                    <div>
                        <span>Material dimiliki oleh</span>

                        <strong>
                            {{ $material->user->name ?? 'Pengguna' }}
                        </strong>
                    </div>

                </div>

                {{-- TOMBOL AKSI --}}
                @auth

                    @if($material->user_id == Auth::id())

                        {{-- PEMILIK MATERIAL --}}
                        <div class="detail-actions">

                            <a
                                href="{{ route('materials.edit', $material->id) }}"
                                class="btn-detail-edit"
                            >
                                ✏ Edit Material
                            </a>

                            <form
                                action="{{ route('materials.destroy', $material->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus material ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn-detail-delete"
                                >
                                    🗑 Hapus Material
                                </button>
                            </form>

                        </div>

                    @else

                        {{-- PENGGUNA LAIN --}}
                        <div class="detail-actions">

                            @if($material->status === 'available' && $material->quantity > 0)

                                @if($material->method === 'barter')

                                    {{-- AJUKAN BARTER --}}
                                    <a
                                        href="{{ route('barter.create', $material->id) }}"
                                        class="btn-request"
                                    >
                                        🔄 Ajukan Barter Material
                                    </a>

                                @else

                                    {{-- AJUKAN PERMINTAAN BIASA --}}
                                    <a
                                        href="{{ route('requests.create', $material->id) }}"
                                        class="btn-request"
                                    >
                                        Ajukan Permintaan
                                    </a>

                                @endif

                            @else

                                <button
                                    type="button"
                                    class="btn-request"
                                    disabled
                                >
                                    Material Tidak Tersedia
                                </button>

                            @endif

                        </div>

                    @endif

                @endauth

            </div>

        </div>

    </div>

</main>

@include('partials.footer')

</body>
</html>
