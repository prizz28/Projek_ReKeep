<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Permintaan | ReKeep</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/materials.css') }}">
    <link rel="stylesheet" href="{{ asset('css/material-requests.css') }}">

    <style>
        .history-list {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .history-item {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
            box-shadow: var(--shadow);
        }

        .history-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 15px;
        }

        .history-item h2 {
            color: var(--dark-green);
            font-size: 17px;
            margin-bottom: 6px;
        }

        .history-item p {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 6px;
        }

        .request-status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-pending {
            background: #FFF4D6;
            color: #9A6700;
        }

        .status-approved {
            background: #E2F4E7;
            color: #218348;
        }

        .status-rejected {
            background: #FDE8E7;
            color: #B42318;
        }

        .status-completed {
            background: #E5EAFE;
            color: #4056A1;
        }

        .status-cancelled {
            background: #EEEEEE;
            color: #666666;
        }

        .history-message {
            background: #F8FAF7;
            border-radius: 8px;
            padding: 12px;
            margin-top: 12px;
        }

        .history-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 18px;
        }

        .btn-history-cancel {
            background: #FFF0F0;
            color: #B42318;
            border: 1px solid #FFD0D0;
            border-radius: 8px;
            padding: 9px 15px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-history-cancel:hover {
            background: #FDE0E0;
        }

        .history-empty {
            text-align: center;
            background: white;
            border: 1px dashed var(--border);
            border-radius: 14px;
            padding: 45px 20px;
            color: var(--muted);
        }

        .history-empty h2 {
            color: var(--dark-green);
            font-size: 18px;
            margin-bottom: 8px;
        }

        .history-links {
            display: flex;
            gap: 12px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .history-links a {
            text-decoration: none;
            color: var(--green);
            font-size: 12px;
            font-weight: 600;
        }

        @media (max-width: 600px) {
            .history-top {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<header class="navbar">
    <div class="container">
        <a href="/" class="logo">ReKeep</a>

        <nav class="nav-menu">
            <a href="/">Beranda</a>
            <a href="{{ route('materials.index') }}">Material</a>
            <a href="{{ route('wanted-posts.index') }}">Wanted Posts</a>
            <a href="{{ route('requests.history') }}" class="active">
                Permintaan
            </a>
        </nav>

        <div class="nav-auth">
            @auth
                <span>{{ auth()->user()->name }}</span>
            @endauth
        </div>
    </div>
</header>

<main class="request-page">
    <div class="container">

        <div class="request-heading">
            <h1>Riwayat Permintaan</h1>
            <p>
                Lihat perkembangan permintaan material yang telah kamu ajukan.
            </p>
        </div>

        <div class="history-links">
            <a href="{{ route('requests.history') }}">Permintaan Saya</a>
            <a href="{{ route('requests.incoming') }}">Permintaan Masuk</a>
        </div>

        @if (session('success'))
            <div class="request-alert request-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="request-alert request-alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if ($requests->count() > 0)

            <div class="history-list">

                @foreach ($requests as $item)

                    <div class="history-item">

                        <div class="history-top">
                            <div>
                                <h2>
                                    {{ $item->material->name ?? 'Material tidak ditemukan' }}
                                </h2>

                                <p>
                                    Pemilik:
                                    {{ $item->material->user->name ?? '-' }}
                                </p>

                                <p>
                                    Tanggal pengajuan:
                                    {{ $item->created_at->format('d M Y, H:i') }}
                                </p>
                            </div>

                            <span class="request-status status-{{ $item->status }}">
                                @switch($item->status)
                                    @case('pending')
                                        Menunggu Persetujuan
                                        @break

                                    @case('approved')
                                        Disetujui
                                        @break

                                    @case('rejected')
                                        Ditolak
                                        @break

                                    @case('completed')
                                        Selesai
                                        @break

                                    @case('cancelled')
                                        Dibatalkan
                                        @break

                                    @default
                                        {{ ucfirst($item->status) }}
                                @endswitch
                            </span>
                        </div>

                        <p>
                            Jumlah diminta:
                            <strong>
                                {{ $item->quantity }}
                                {{ $item->material->unit ?? '' }}
                            </strong>
                        </p>

                        @if ($item->message)
                            <div class="history-message">
                                <p><strong>Pesan:</strong></p>
                                <p>{{ $item->message }}</p>
                            </div>
                        @endif

                        {{-- Informasi penyerahan dan penerimaan --}}
                        @if ($item->handed_over_at)
                            <div class="history-message">

                                <p>
                                    <strong>Penyerahan material:</strong>
                                    {{ $item->handed_over_at->format('d M Y, H:i') }}
                                </p>

                                @if ($item->received_at)

                                    <p>
                                        <strong>Penerimaan material:</strong>
                                        {{ $item->received_at->format('d M Y, H:i') }}
                                    </p>

                                @else

                                    <p style="color: #9A6700;">
                                        Pemilik sudah mengonfirmasi penyerahan.
                                        Silakan konfirmasi jika material sudah kamu terima.
                                    </p>

                                    <form
                                        action="{{ route('requests.confirmReceived', $item->id) }}"
                                        method="POST"
                                        style="margin-top: 12px;"
                                        onsubmit="return confirm('Apakah kamu sudah menerima material ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn-request-submit">
                                            Konfirmasi Penerimaan
                                        </button>
                                    </form>

                                @endif

                            </div>
                        @endif

                        {{-- Tombol pembatalan --}}
                        @if (
                            $item->status === 'pending' ||
                            (
                                $item->status === 'approved' &&
                                !$item->handed_over_at
                            )
                        )
                            <div class="history-actions">

                                <form
                                    action="{{ route('requests.cancel', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin membatalkan permintaan ini?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn-history-cancel">
                                        Batalkan Permintaan
                                    </button>
                                </form>

                            </div>
                        @endif

                    </div>

                @endforeach

            </div>

            <div style="margin-top: 25px;">
                {{ $requests->links() }}
            </div>

        @else

            <div class="history-empty">
                <h2>Belum Ada Permintaan</h2>

                <p>
                    Kamu belum pernah mengajukan permintaan material.
                </p>

                <a
                    href="{{ route('materials.index') }}"
                    class="btn-request-submit"
                    style="display: inline-block; margin-top: 18px; text-decoration: none;"
                >
                    Jelajahi Material
                </a>
            </div>

        @endif

    </div>
</main>

</body>
</html>
