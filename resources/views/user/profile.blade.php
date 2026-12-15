<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna | ReKeep</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/materials.css') }}">

    <style>
        .profile-section {
            padding: 50px 0 75px;
        }

        .profile-card {
            background: white;
            border-radius: 22px;
            padding: 30px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .06);
            margin-bottom: 25px;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #e7f5e9;
        }

        .profile-name {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .profile-subtitle {
            color: #777;
            font-size: 14px;
        }

        .profile-button {
            display: inline-block;
            padding: 12px 22px;
            border-radius: 10px;
            background: #31864a;
            color: white;
            border: 0;
            text-decoration: none;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .profile-button:hover {
            background: #246c39;
            color: white;
        }

        .secondary-button {
            background: #777;
        }

        .profile-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-top: 20px;
        }

        .info-item {
            padding: 20px;
            background: #f7faf7;
            border-radius: 13px;
        }

        .info-item small {
            display: block;
            color: #777;
            margin-bottom: 7px;
        }

        .info-item strong {
            color: #263b2b;
            overflow-wrap: anywhere;
        }

        .info-item.full-width {
            grid-column: 1 / -1;
        }

        .profile-form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full {
            grid-column: 1/-1;
        }

        .form-group label {
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input,
        .form-group textarea {
            padding: 13px 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-family: inherit;
            width: 100%;
        }

        .form-group textarea {
            min-height: 110px;
            resize: vertical;
        }

        .success-message {
            background: #e7f7e9;
            color: #26743b;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .error-message {
            color: #dc3545;
            font-size: 13px;
        }

        .badge-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-top: 20px;
        }

        .badge-card {
            background: #f7faf7;
            padding: 22px 15px;
            border-radius: 15px;
            text-align: center;
            border: 2px solid #e5e5e5;
        }

        .badge-card.achieved {
            border-color: #31864a;
            background: #eff9f0;
        }

        .badge-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .badge-status {
            display: inline-block;
            margin-top: 10px;
            font-size: 12px;
            font-weight: 700;
        }

        .section-title {
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        @media(max-width:600px) {
            .profile-card {
                padding: 22px;
            }

            .profile-info,
            .profile-form,
            .badge-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .profile-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>
    @include('partials.navbar')

    <main>
        <section class="profile-section">
            <div class="container">

                @if(session('success'))
                    <div class="success-message">{{ session('success') }}</div>
                @endif

                {{-- MODE EDIT --}}
                @if(request()->query('edit') == '1')

                    <div class="profile-card">
                        <h2 class="section-title">Edit Profil Saya</h2>

                        <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="profile-form">

                                <div class="form-group full">
                                    <label>Foto Profil</label>
                                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp">
                                    @error('avatar') <span class="error-message">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Nama Lengkap</label>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                                    @error('name') <span class="error-message">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                                    @error('email') <span class="error-message">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group full">
                                    <label>Lokasi</label>
                                    <input type="text" name="location" value="{{ old('location', $user->location) }}"
                                        placeholder="Kota, Provinsi">
                                    @error('location') <span class="error-message">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group full">
                                    <label>Tentang Saya</label>
                                    <textarea name="bio" maxlength="500"
                                        placeholder="Ceritakan sedikit tentang dirimu...">{{ old('bio', $user->bio) }}</textarea>
                                    @error('bio') <span class="error-message">{{ $message }}</span> @enderror
                                </div>

                            </div>

                            <div style="margin-top:25px;display:flex;gap:12px;flex-wrap:wrap;">
                                <button type="submit" class="profile-button">Simpan Perubahan</button>
                                <a href="{{ route('user.profile') }}" class="profile-button secondary-button">Batal</a>
                            </div>
                        </form>
                    </div>

                    {{-- MODE LIHAT PROFIL --}}
                @else

                    <div class="profile-card">
                        <div class="profile-header">
                            <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) }}"
                                class="profile-avatar" alt="Foto profil">

                            <div style="flex:1;">
                                <h1 class="profile-name">{{ $user->name }}</h1>
                                <p class="profile-subtitle">Anggota ReKeep</p>
                                <p class="profile-subtitle">
                                    Bergabung sejak {{ $user->created_at->format('d F Y') }}
                                </p>
                                <a href="{{ route('user.profile', ['edit' => 1]) }}" class="profile-button"
                                    style="margin-top:15px;">
                                    Edit Profil
                                </a>
                            </div>
                        </div>

                        <hr style="margin:25px 0;">

                        <h2 class="section-title">Informasi Pengguna</h2>

                        <div class="profile-info">
                            <div class="info-item">
                                <small>Nama Lengkap</small>
                                <strong>{{ $user->name }}</strong>
                            </div>
                            <div class="info-item">
                                <small>Email</small>
                                <strong>{{ $user->email }}</strong>
                            </div>
                            <div class="info-item">
                                <small>Lokasi</small>
                                <strong>{{ $user->location ?: 'Belum diisi' }}</strong>
                            </div>
                            <div class="info-item">
                                <small>Tentang Saya</small>
                                <strong>{{ $user->bio ?: 'Belum ada deskripsi.' }}</strong>
                            </div>
                        </div>
                    </div>

                @endif

                {{-- STATISTIK --}}
                <div class="profile-card">
                    <h2 class="section-title">Aktivitas Saya</h2>

                    <div class="profile-info">
                        <div class="info-item">
                            <small>Material Dibagikan</small>
                            <strong>{{ $totalMaterials }}</strong>
                        </div>
                        <div class="info-item">
                            <small>Wanted Posts</small>
                            <strong>{{ $totalWantedPosts }}</strong>
                        </div>
                        <div class="info-item">
                            <small>Permintaan Diajukan</small>
                            <strong>{{ $totalRequests }}</strong>
                        </div>
                        <div class="info-item">
                            <small>Transaksi Selesai</small>
                            <strong>{{ $totalTransactions }}</strong>
                        </div>
                        <div class="info-item full-width">
                            <small>Total Poin</small>
                            <strong>{{ $totalPoints }} Poin</strong>
                        </div>
                    </div>
                </div>

                {{-- BADGE --}}
                <div class="profile-card">
                    <h2 class="section-title">Pencapaian Saya</h2>
                    <p>Terus berkontribusi untuk mendapatkan berbagai badge ReKeep!</p>

                    <div class="badge-grid">
                        @foreach($badges as $badge)
                            <div class="badge-card {{ $badge['achieved'] ? 'achieved' : '' }}">
                                <div class="badge-icon">{{ $badge['icon'] }}</div>
                                <h3>{{ $badge['name'] }}</h3>
                                <p>{{ $badge['description'] }}</p>
                                <span class="badge-status">
                                    {{ $badge['achieved'] ? '✓ Diperoleh' : 'Belum Diperoleh' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </section>
    </main>

    @include('partials.footer')
</body>

</html>