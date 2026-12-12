<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Leaderboard | ReKeep</title>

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
            margin-bottom: 35px;
        }

        .page-heading h1 {
            color: var(--dark-green);
            font-size: 30px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: var(--muted);
        }

        .leaderboard-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: var(--shadow);
        }

        .leaderboard-table {
            width: 100%;
            border-collapse: collapse;
        }

        .leaderboard-table th,
        .leaderboard-table td {
            padding: 16px 12px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        .leaderboard-table th {
            color: var(--muted);
            font-size: 13px;
        }

        .leaderboard-table td {
            font-size: 14px;
        }

        .rank {
            font-weight: 700;
            color: var(--green);
        }

        .points {
            font-weight: 700;
            color: var(--green);
        }

        .empty-state {
            text-align: center;
            padding: 35px 10px;
            color: var(--muted);
        }

        .page-links {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .page-links a {
            text-decoration: none;
            color: var(--green);
            font-weight: 600;
        }

        @media (max-width: 600px) {
            .leaderboard-card {
                padding: 12px;
                overflow-x: auto;
            }

            .leaderboard-table {
                min-width: 500px;
            }

            .page-heading h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

    @include('partials.navbar')

    <main class="appreciation-page">

        <div class="page-heading">
            <h1>🏆 Leaderboard ReKeep</h1>
            <p>
                Apresiasi untuk pengguna yang berkontribusi
                melalui transaksi material.
            </p>
        </div>

        <section class="leaderboard-card">

            @if ($leaderboard->isEmpty())

                <div class="empty-state">
                    <h3>Belum ada peringkat</h3>
                    <p>
                        Selesaikan transaksi pertamamu untuk mulai
                        mengumpulkan poin ReKeep.
                    </p>
                </div>

            @else

                <table class="leaderboard-table">
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Nama Pengguna</th>
                            <th>Transaksi Selesai</th>
                            <th>Total Poin</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($leaderboard as $index => $user)
                            <tr>
                                <td class="rank">
                                    #{{ $index + 1 }}
                                </td>

                                <td>
                                    {{ $user->name }}
                                </td>

                                <td>
                                    {{ $user->completed_transactions }}
                                </td>

                                <td class="points">
                                    {{ $user->points }} poin
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @endif

        </section>

        <div class="page-links">
            <a href="{{ route('appreciation.badges') }}">
                Lihat Badge Saya →
            </a>

            <a href="{{ route('user.dashboard') }}">
                Kembali ke Dashboard
            </a>
        </div>

    </main>

    @include('partials.footer')

</body>
</html>
