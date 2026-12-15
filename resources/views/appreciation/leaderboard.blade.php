
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Leaderboard | ReKeep</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/materials.css') }}">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--cream);
            color: var(--text);
        }

        .appreciation-page {
            width: 100%;
            max-width: 1000px;
            margin: 50px auto;
            padding: 0 20px;
            min-height: 60vh;
        }

        .page-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .page-heading h1 {
            color: var(--dark-green);
            font-size: 32px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 14px;
        }

        /* LEADERBOARD LAYOUT */

        .leaderboard-layout {
            display: grid;
            grid-template-columns: 320px minmax(0, 1fr);
            gap: 25px;
            align-items: start;
            width: 100%;
        }

        /* TOP CONTRIBUTOR */

        .top-contributor {
            width: 100%;
            max-width: 320px;
            min-height: 0;
            background: white;
            border-radius: 22px;
            padding: 25px 20px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .top-rank {
            background: var(--yellow);
            color: var(--dark-green);
            padding: 10px 35px;
            border-radius: 0 0 15px 15px;
            font-weight: 700;
            font-size: 14px;
            margin-top: -30px;
            margin-bottom: 25px;
        }

        .top-avatar {
            width: 135px;
            height: 135px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid #E8F5EA;
            margin-bottom: 15px;
        }

        .top-trophy {
            font-size: 38px;
            margin-bottom: 8px;
        }

        .top-contributor h2 {
            color: var(--dark-green);
            font-size: 22px;
            margin-bottom: 5px;
            overflow-wrap: anywhere;
        }

        .top-contributor .subtitle {
            color: var(--muted);
            font-size: 13px;
        }

        .top-points {
            width: 100%;
            background: #E7F5E9;
            padding: 15px;
            margin-top: 20px;
            border-radius: 12px;
        }

        .top-points strong {
            display: block;
            color: var(--green);
            font-size: 38px;
            line-height: 1.3;
        }

        .top-points span {
            color: var(--muted);
            font-size: 13px;
        }

        .top-transactions {
            margin-top: 15px;
            color: var(--muted);
            font-size: 12px;
        }

        /* RANKING LIST */

        .ranking-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .ranking-card {
            display: flex;
            align-items: center;
            gap: 15px;
            width: 100%;
            min-height: 100px;
            background: white;
            padding: 18px;
            border-radius: 15px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            transition: .2s;
            min-width: 0;
        }

        .ranking-card:hover {
            transform: translateY(-3px);
        }

        .ranking-number {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark-green);
            min-width: 35px;
            text-align: center;
        }

        .ranking-avatar {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #E8F5EA;
            flex-shrink: 0;
        }

        .ranking-info {
            flex: 1;
            min-width: 0;
        }

        .ranking-info h3 {
            color: var(--dark-green);
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        .ranking-info p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 4px;
        }

        .ranking-points {
            background: var(--green);
            color: white;
            padding: 12px 15px;
            border-radius: 10px;
            text-align: center;
            min-width: 95px;
            flex-shrink: 0;
        }

        .ranking-points small {
            display: block;
            font-size: 10px;
        }

        .ranking-points strong {
            font-size: 20px;
        }

        /* EMPTY STATE */

        .empty-state {
            background: white;
            border-radius: 18px;
            padding: 50px 20px;
            text-align: center;
            box-shadow: var(--shadow);
            color: var(--muted);
        }

        .empty-state h3 {
            color: var(--dark-green);
            margin-bottom: 10px;
        }

        .empty-icon {
            font-size: 50px;
            margin-bottom: 15px;
        }

        /* NAVIGATION */

        .page-links {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin-top: 35px;
            flex-wrap: wrap;
        }

        .page-links a {
            color: var(--green);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .page-links a:hover {
            color: var(--dark-green);
        }

        /* TABLET */

        @media (max-width: 850px) {
            .leaderboard-layout {
                grid-template-columns: 1fr;
                justify-items: center;
            }

            .top-contributor {
                max-width: 400px;
                width: 100%;
            }

            .ranking-list {
                width: 100%;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* MOBILE */

        @media (max-width: 600px) {
            .appreciation-page {
                margin: 35px auto;
                padding: 0 15px;
            }

            .page-heading {
                margin-bottom: 25px;
            }

            .page-heading h1 {
                font-size: 25px;
            }

            .page-heading p {
                font-size: 12px;
            }

            .ranking-list {
                grid-template-columns: 1fr;
            }

            .ranking-card {
                padding: 13px 10px;
                gap: 10px;
            }

            .ranking-avatar {
                width: 48px;
                height: 48px;
            }

            .ranking-info h3 {
                font-size: 13px;
            }

            .ranking-points {
                min-width: 75px;
                padding: 10px 8px;
            }

            .ranking-points strong {
                font-size: 17px;
            }

            .page-links {
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }
        }

        /* Jika leaderboard hanya memiliki 1 pengguna */
        .leaderboard-layout.single-user {
            grid-template-columns: minmax(0, 500px);
            justify-content: center;
        }

        /* RESPONSIVE SINGLE USER */
        @media (max-width: 600px) {
            .leaderboard-layout.single-user {
                grid-template-columns: 320px;
                justify-content: center;
            }

            .top-contributor {
                width: 100%;
                min-width: 0;
            }
        }
    </style>
</head>

<body>

@include('partials.navbar')

<main class="appreciation-page">

    <div class="page-heading">
        <span class="eyebrow">REUSE • RECYCLE • REKEEP</span>
        <h1>Leaderboard ReKeep</h1>
        <p>
            Apresiasi untuk pengguna yang berkontribusi
            melalui transaksi material.
        </p>
    </div>

    @if ($leaderboard->isEmpty())

        <div class="empty-state">
            <div class="empty-icon">🏆</div>
            <h3>Belum ada peringkat</h3>
            <p>
                Selesaikan transaksi pertamamu untuk mulai
                mengumpulkan poin ReKeep.
            </p>
        </div>

    @else

        <div class="leaderboard-layout {{ $leaderboard->count() === 1 ? 'single-user' : '' }}">

            {{-- TOP CONTRIBUTOR --}}
            @php
                $topUser = $leaderboard->first();
            @endphp

            <section class="top-contributor">

                <div class="top-rank">
                    🥇 TOP CONTRIBUTOR
                </div>

                <img
                    src="{{ $topUser->avatar
                        ? asset('storage/' . $topUser->avatar)
                        : 'https://ui-avatars.com/api/?name=' . urlencode($topUser->name)
                    }}"
                    alt="Foto {{ $topUser->name }}"
                    class="top-avatar"
                >

                <div class="top-trophy">🏆</div>

                <h2>{{ $topUser->name }}</h2>

                <p class="subtitle">Kontributor Terbaik ReKeep</p>

                <div class="top-points">
                    <strong>{{ number_format($topUser->points) }}</strong>
                    <span>Total Poin</span>
                </div>

                <div class="top-transactions">
                    📦 {{ $topUser->completed_transactions }}
                    Transaksi Selesai
                </div>

            </section>

            {{-- RANKING LIST --}}
            <section class="ranking-list">

                @foreach ($leaderboard->skip(1)->values() as $index => $user)

                    <article class="ranking-card">

                        <div class="ranking-number">
                            #{{ $index + 2 }}
                        </div>

                        <img
                            src="{{ $user->avatar
                                ? asset('storage/' . $user->avatar)
                                : 'https://ui-avatars.com/api/?name=' . urlencode($user->name)
                            }}"
                            alt="Foto {{ $user->name }}"
                            class="ranking-avatar"
                        >

                        <div class="ranking-info">
                            <h3>{{ $user->name }}</h3>
                            <p>
                                📦 {{ $user->completed_transactions }}
                                Transaksi selesai
                            </p>
                        </div>

                        <div class="ranking-points">
                            <small>POINTS</small>
                            <strong>{{ number_format($user->points) }}</strong>
                        </div>

                    </article>

                @endforeach

            </section>

        </div>

    @endif

    <div class="page-links">

        <a href="{{ route('user.dashboard') }}">
            Kembali ke Dashboard
        </a>
    </div>

</main>

@include('partials.footer')

</body>
</html>