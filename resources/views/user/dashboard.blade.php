<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | ReKeep</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/materials.css') }}">

    <style>
        .dashboard-section {
            padding: 55px 0 75px;
        }

        .dashboard-hero {
            background: linear-gradient(115deg, #103B27, #269B55);
            border-radius: 24px;
            padding: 55px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
            margin-bottom: 45px;
        }

        .dashboard-hero h1 {
            color: #FFFFFF;
            font-size: 38px;
            line-height: 1.3;
            margin: 15px 0;
        }

        .dashboard-hero p {
            color: #E5F3E9;
            max-width: 550px;
            line-height: 1.8;
        }

        .dashboard-hero .eyebrow {
            color: #D2E5D7;
        }

        .dashboard-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .dashboard-actions a {
            text-decoration: none;
        }

        .dashboard-illustration {
            font-size: 115px;
            background: white;
            width: 190px;
            height: 190px;
            min-width: 190px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .dashboard-heading {
            margin-bottom: 25px;
        }

        .dashboard-heading h2 {
            color: var(--dark-green);
            font-size: 25px;
            margin-bottom: 8px;
        }

        .dashboard-heading p {
            color: var(--muted);
        }

        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 45px;
        }

        .dashboard-stat {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }

        .dashboard-stat .stat-icon {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .dashboard-stat h3 {
            font-size: 30px;
            color: var(--dark-green);
            margin: 0;
        }

        .dashboard-stat p {
            color: var(--muted);
            margin-top: 5px;
            font-size: 14px;
        }

        .dashboard-links {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .dashboard-link {
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 25px;
            text-decoration: none;
            box-shadow: var(--shadow);
            transition: .2s;
        }

        .dashboard-link:hover {
            transform: translateY(-4px);
        }

        .dashboard-link h3 {
            color: var(--dark-green);
            margin: 10px 0;
        }

        .dashboard-link p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
        }

        .dashboard-link span {
            color: var(--green);
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .dashboard-hero {
                padding: 30px;
            }

            .dashboard-hero h1 {
                font-size: 28px;
            }

            .dashboard-illustration {
                display: none;
            }

            .dashboard-stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .dashboard-links {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 420px) {
            .dashboard-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    @include('partials.navbar')

    <main class="dashboard-section">
        <div class="container">

            {{-- HERO DASHBOARD --}}
            <section class="dashboard-hero" data-aos="fade-up">
                <div>
                    <span class="eyebrow">REUSE • RECYCLE • REKEEP</span>

                    <h1>
                        Halo, {{ $user->name }}!<br>
                        Selamat Datang di ReKeep.
                    </h1>

                    <p>
                        Senang melihatmu kembali! Yuk, lanjutkan langkah kecil
                        untuk mengurangi limbah dan memberikan kehidupan baru
                        pada material yang masih bisa dimanfaatkan.
                    </p>

                    <div class="dashboard-actions">
                        <a href="{{ route('materials.index') }}" class="btn-primary">
                            Jelajahi Material
                        </a>

                        <a href="{{ route('wanted-posts.index') }}" class="btn-primary">
                            Lihat Wanted Posts
                        </a>
                    </div>
                </div>

                <div class="dashboard-illustration">♻️</div>
            </section>

            {{-- AKTIVITAS SAYA --}}
            <section>
                <div class="dashboard-heading">
                    <h2>Aktivitas Saya</h2>
                    <p>Ringkasan aktivitasmu selama menggunakan ReKeep.</p>
                </div>

                <div class="dashboard-stats">

                    <div class="dashboard-stat" data-aos="zoom-in" data-aos-delay="0">
                        <div class="stat-icon">📦</div>
                        <h3>{{ $totalMaterials }}</h3>
                        <p>Material Saya</p>
                    </div>

                    <div class="dashboard-stat" data-aos="zoom-in" data-aos-delay="100">
                        <div class="stat-icon">🔎</div>
                        <h3>{{ $totalWantedPosts }}</h3>
                        <p>Wanted Posts Saya</p>
                    </div>

                    <div class="dashboard-stat" data-aos="zoom-in" data-aos-delay="200">
                        <div class="stat-icon">📨</div>
                        <h3>{{ $totalRequests }}</h3>
                        <p>Permintaan Diajukan</p>
                    </div>

                    <div class="dashboard-stat" data-aos="zoom-in" data-aos-delay="300">
                        <div class="stat-icon">📥</div>
                        <h3>{{ $incomingRequests }}</h3>
                        <p>Permintaan Masuk</p>
                    </div>

                </div>
            </section>

            {{-- JELAJAHI REKEEP --}}
            <section>
                <div class="dashboard-heading">
                    <h2>Jelajahi ReKeep</h2>
                    <p>Pilih fitur yang ingin kamu gunakan.</p>
                </div>

                <div class="dashboard-links">

                    {{-- MATERIAL --}}
                    <a href="{{ route('materials.index') }}" class="dashboard-link" data-aos="fade-right">

                        <div class="stat-icon">♻️</div>
                        <h3>Material</h3>
                        <p>
                            Temukan material yang tersedia atau bagikan
                            material yang masih bisa dimanfaatkan.
                        </p>
                        <span>Lihat Material →</span>
                    </a>

                    {{-- WANTED POSTS --}}
                    <a href="{{ route('wanted-posts.index') }}" class="dashboard-link" data-aos="fade-left">

                        <div class="stat-icon">🔍</div>
                        <h3>Wanted Posts</h3>
                        <p>
                            Cari material yang kamu butuhkan atau buat
                            postingan kebutuhan material.
                        </p>
                        <span>Lihat Wanted Posts →</span>
                    </a>

                    {{-- RIWAYAT PERMINTAAN --}}
                    <a href="{{ route('requests.history') }}" class="dashboard-link" data-aos="fade-right"
                        data-aos-delay="100">

                        <div class="stat-icon">📋</div>
                        <h3>Riwayat Permintaan</h3>
                        <p>
                            Pantau permintaan material yang pernah
                            kamu ajukan kepada pengguna lain.
                        </p>
                        <span>Lihat Riwayat →</span>
                    </a>

                    {{-- PERMINTAAN MASUK --}}
                    <a href="{{ route('requests.incoming') }}" class="dashboard-link" data-aos="fade-left"
                        data-aos-delay="100">

                        <div class="stat-icon">📬</div>
                        <h3>Permintaan Masuk</h3>
                        <p>
                            Periksa dan kelola permintaan dari pengguna
                            lain terhadap material milikmu.
                        </p>
                        <span>Lihat Permintaan →</span>
                    </a>

                </div>
            </section>

        </div>
    </main>

    @include('partials.footer')

</body>

</html>