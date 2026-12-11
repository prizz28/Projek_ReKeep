<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Permintaan Masuk | ReKeep</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/materials.css') }}">
    <link rel="stylesheet" href="{{ asset('css/material-requests.css') }}">

    <style>
        .incoming-list {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .incoming-item {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
            box-shadow: var(--shadow);
        }

        .incoming-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 15px;
        }

        .incoming-item h2 {
            color: var(--dark-green);
            font-size: 17px;
            margin-bottom: 6px;
        }

        .incoming-item p {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 7px;
        }

        .incoming-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .btn-incoming {
            padding: 9px 16px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            border: none;
        }

        .btn-approve {
            background: var(--green);
            color: white;
        }

        .btn-approve:hover {
            background: var(--dark-green);
        }

        .btn-reject {
            background: #FFF0F0;
            color: #B42318;
            border: 1px solid #FFD0D0;
        }

        .btn-reject:hover {
            background: #FDE0E0;
        }

        .btn-complete {
            background: #E5EAFE;
            color: #4056A1;
            border: 1px solid #CCD5FF;
        }

        .btn-complete:hover {
            background: #D9E1FF;
        }

        .incoming-empty {
            text-align: center;
            background: white;
            border: 1px dashed var(--border);
            border-radius: 14px;
            padding: 45px 20px;
            color: var(--muted);
        }

        .incoming-empty h2 {
            color: var(--dark-green);
            font-size: 18px;
            margin-bottom: 8px;
        }

        .incoming-links {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .incoming-links a {
            text-decoration: none;
            color: var(--green);
            font-size: 12px;
            font-weight: 600;
        }

        .incoming-message {
            background: #F8FAF7;
            border-radius: 8px;
            padding: 12px;
            margin-top: 12px;
        }

        @media (max-width: 600px) {
            .incoming-top {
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
            <h1>Permintaan Masuk</h1>
            <p>
                Kelola permintaan material yang diajukan oleh pengguna lain.
            </p>
        </div>

        <div class="incoming-links">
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

            <div class="incoming-list">
                @foreach ($requests as $item)

                    <div class="incoming-item">

                        <div class="incoming-top">
                            <div>
                                <h2>{{ $item->material->name ?? 'Material tidak ditemukan' }}</h2>

                                <p>
                                    Pengaju:
                                    <strong>{{ $item->user->name ?? '-' }}</strong>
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

                        <p>
                            Stok material saat ini:
                            <strong>
                                {{ $item->material->quantity ?? 0 }}
                                {{ $item->material->unit ?? '' }}
                            </strong>
                        </p>

                        @if ($item->message)
                            <div class="incoming-message">
                                <p><strong>Pesan dari pengaju:</strong></p>
                                <p>{{ $item->message }}</p>
                            </div>
                        @endif

                        @if ($item->status === 'pending')
                            <div class="incoming-actions">

                                <form
                                    action="{{ route('requests.reject', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menolak permintaan ini?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn-incoming btn-reject">
                                        Tolak
                                    </button>
                                </form>

                                <form
                                    action="{{ route('requests.approve', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Setujui permintaan ini dan kurangi stok material?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn-incoming btn-approve">
                                        Setujui
                                    </button>
                                </form>

                            </div>

                        @elseif ($item->status === 'approved')

                            @if (!$item->handed_over_at)
                                <div class="incoming-actions">
                                    <form
                                        action="{{ route('requests.complete', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Konfirmasi bahwa material sudah diserahkan kepada pengaju?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn-incoming btn-complete">
                                            Konfirmasi Penyerahan
                                        </button>
                                    </form>
                                </div>
                            @else
                                <p style="margin-top: 15px; color: #218348;">
                                    Penyerahan telah dikonfirmasi pada
                                    {{ $item->handed_over_at->format('d M Y, H:i') }}.
                                    Menunggu konfirmasi penerimaan dari pengaju.
                                </p>
                            @endif

                        @endif

                    </div>

                @endforeach
            </div>

            <div style="margin-top: 25px;">
                {{ $requests->links() }}
            </div>

        @else

            <div class="incoming-empty">
                <h2>Belum Ada Permintaan Masuk</h2>
                <p>
                    Saat ini belum ada pengguna yang mengajukan permintaan terhadap material milikmu.
                </p>
            </div>

        @endif

    </div>
</main>

</body>
</html>
