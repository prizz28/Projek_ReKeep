<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Badge Saya | ReKeep</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/materials.css') }}">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--cream);
            color: var(--text);
        }

        .appreciation-page {
            max-width: 1000px;
            margin: 50px auto;
            padding: 0 20px;
            min-height: 60vh;
        }

        .page-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .page-heading h1 {
            color: var(--dark-green);
            font-size: 30px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: var(--muted);
        }

        .points-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .points-number {
            color: var(--green);
            font-size: 38px;
            font-weight: 700;
        }

        .badge-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .badge-card {
            background: white;
            border-radius: 16px;
            padding: 25px 18px;
            text-align: center;
            box-shadow: var(--shadow);
            border: 2px solid var(--border);
        }

        .badge-card.achieved {
            border-color: var(--green);
        }

        .badge-icon {
            font-size: 42px;
            margin-bottom: 12px;
        }

        .badge-card h3 {
            color: var(--dark-green);
            margin-bottom: 8px;
        }

        .badge-card p {
            font-size: 13px;
            color: var(--muted);
        }

        .badge-status {
            display: inline-block;
            margin-top: 15px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            background: #f0f2ef;
            color: var(--muted);
        }

        .badge-card.achieved .badge-status {
            background: #e5f5eb;
            color: var(--green);
        }

        .page-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .page-links a {
            text-decoration: none;
            color: var(--green);
            font-weight: 600;
        }

        @media (max-width: 700px) {
            .badge-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    @include('partials.navbar')

    <main class="appreciation-page">

        <div class="page-heading">
            <h1>🎖️ Badge Saya</h1>
            <p>
                Setiap transaksi selesai adalah langkah kecil
                untuk mengurangi barang yang terbuang.
            </p>
        </div>

        <section class="points-card">
            <p>Total Poin Kamu</p>

            <div class="points-number">
                {{ $totalPoints }}
            </div>

            <p>
                {{ $totalTransactions }} transaksi berhasil diselesaikan
                sebagai pemilik material.
            </p>
        </section>

        <section class="badge-grid">

            @foreach ($badges as $badge)
                <div class="badge-card {{ $badge['achieved'] ? 'achieved' : '' }}">

                    <div class="badge-icon">
                        @if ($badge['name'] === 'Pemula')
                            🌱
                        @elseif ($badge['name'] === 'Peduli')
                            🌿
                        @else
                            🏆
                        @endif
                    </div>

                    <h3>{{ $badge['name'] }}</h3>

                    <p>{{ $badge['description'] }}</p>

                    <p>
                        Target: {{ $badge['target'] }} transaksi
                    </p>

                    <span class="badge-status">
                        {{ $badge['achieved'] ? '✓ Diperoleh' : 'Belum Diperoleh' }}
                    </span>

                </div>
            @endforeach

        </section>

        <div class="page-links">
            <a href="{{ route('appreciation.leaderboard') }}">
                Lihat Leaderboard →
            </a>

            <a href="{{ route('user.dashboard') }}">
                Kembali ke Dashboard
            </a>
        </div>

    </main>

    @include('partials.footer')

</body>
</html>
