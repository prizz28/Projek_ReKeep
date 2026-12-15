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

        .history-links a:hover {
            text-decoration: underline;
        }

        /* =========================
           TAMPILAN BARTER
        ========================= */

        .barter-group {
            margin-top: 40px;
            margin-bottom: 35px;
            scroll-margin-top: 100px;
        }

        .barter-group h2 {
            color: var(--dark-green);
            margin-bottom: 20px;
            font-size: 23px;
        }

        .barter-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 18px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
        }

        .barter-card h3 {
            color: var(--dark-green);
            margin-bottom: 15px;
            font-size: 18px;
        }

        .barter-card p {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 12px;
            line-height: 1.7;
        }

        .barter-material {
            background: #F3FAF5;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .barter-material strong {
            display: block;
            color: var(--dark-green);
            margin-bottom: 5px;
        }

        .barter-status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .barter-status.status-pending {
            background: #FFF3CD;
            color: #856404;
        }

        .barter-status.status-accepted {
            background: #D4EDDA;
            color: #155724;
        }

        .barter-status.status-rejected {
            background: #F8D7DA;
            color: #721C24;
        }

        .barter-status.status-completed {
            background: #D1ECF1;
            color: #0C5460;
        }

        .barter-status.status-cancelled {
            background: #E2E3E5;
            color: #383D41;
        }

        .barter-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        .barter-actions form {
            margin: 0;
        }

        .barter-actions button {
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-family: inherit;
            font-weight: 600;
            font-size: 12px;
        }

        .btn-barter-accept {
            background: var(--green);
            color: white;
        }

        .btn-barter-reject,
        .btn-barter-cancel {
            background: #FFF0F0;
            color: #D64545;
        }

        .btn-barter-complete {
            background: #E2F4E7;
            color: var(--green);
        }

        .barter-empty {
            background: white;
            border: 1px dashed var(--border);
            border-radius: 15px;
            padding: 35px;
            text-align: center;
            color: var(--muted);
        }

        .barter-empty h3 {
            color: var(--dark-green);
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            .barter-card {
                padding: 18px;
            }

            .barter-group h2 {
                font-size: 20px;
            }
        }

        @media (max-width: 600px) {
            .history-top {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

@include('partials.navbar')

<main class="request-page">
    <div class="container">

        <div class="request-heading">
            <h1>Riwayat Permintaan</h1>
            <p>
                Lihat perkembangan permintaan material dan transaksi barter kamu.
            </p>
        </div>

        <div class="history-links">
            <a href="{{ route('requests.history') }}">Permintaan Saya</a>
            <a href="{{ route('requests.incoming') }}">Permintaan Masuk</a>
            <a href="#incoming">Penawaran Barter Masuk</a>
            <a href="#outgoing">Penawaran Barter Terkirim</a>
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

        {{-- =========================
             RIWAYAT PERMINTAAN MATERIAL
        ========================= --}}

        <div class="barter-group">
            <h2>Riwayat Permintaan Material</h2>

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
                                    {{ rtrim(rtrim(number_format((float) $item->quantity, 2, '.', ''), '0'), '.') }}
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

        {{-- =========================
             PENAWARAN BARTER MASUK
        ========================= --}}

        <div class="barter-group" id="incoming">

            <h2>Penawaran Barter Masuk</h2>

            @forelse ($incomingBarters as $barter)

                <div class="barter-card">

                    <h3>
                        Penawaran dari {{ $barter->sender->name ?? 'Pengguna' }}
                    </h3>

                    <span class="barter-status status-{{ $barter->status }}">
                        @switch($barter->status)
                            @case('pending')
                                Menunggu Persetujuan
                                @break

                            @case('accepted')
                                Diterima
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
                                {{ ucfirst($barter->status) }}
                        @endswitch
                    </span>

                    <div class="barter-material">
                        <strong>Material yang diminta:</strong>
                        {{ $barter->requestedMaterial->name ?? 'Material tidak ditemukan' }}
                    </div>

                    <div class="barter-material">
                        <strong>Material yang ditawarkan:</strong>
                        {{ $barter->offeredMaterial->name ?? 'Material tidak ditemukan' }}
                    </div>

                    @if ($barter->message)
                        <p>
                            <strong>Pesan:</strong>
                            {{ $barter->message }}
                        </p>
                    @endif

                    <p>
                        <strong>Tanggal penawaran:</strong>
                        {{ $barter->created_at->format('d M Y, H:i') }}
                    </p>

                    <div class="barter-actions">

                        @if ($barter->status === 'pending')

                            <form
                                action="{{ route('barter.accept', $barter->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menerima penawaran barter ini?')"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn-barter-accept">
                                    Terima Barter
                                </button>
                            </form>

                            <form
                                action="{{ route('barter.reject', $barter->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menolak penawaran barter ini?')"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn-barter-reject">
                                    Tolak Barter
                                </button>
                            </form>

                        @endif

                        @if ($barter->status === 'accepted')

                            <form
                                action="{{ route('barter.complete', $barter->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menyelesaikan transaksi barter ini?')"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn-barter-complete">
                                    Selesaikan Barter
                                </button>
                            </form>

                        @endif

                    </div>

                </div>

            @empty

                <div class="barter-empty">
                    <h3>Belum Ada Penawaran Barter Masuk</h3>
                    <p>
                        Saat ini belum ada pengguna yang mengirimkan penawaran barter kepadamu.
                    </p>
                </div>

            @endforelse

        </div>

        {{-- =========================
             PENAWARAN BARTER TERKIRIM
        ========================= --}}

        <div class="barter-group" id="outgoing">

            <h2>Penawaran Barter Terkirim</h2>

            @forelse ($outgoingBarters as $barter)

                <div class="barter-card">

                    <h3>
                        Penawaran kepada {{ $barter->receiver->name ?? 'Pengguna' }}
                    </h3>

                    <span class="barter-status status-{{ $barter->status }}">
                        @switch($barter->status)
                            @case('pending')
                                Menunggu Persetujuan
                                @break

                            @case('accepted')
                                Diterima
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
                                {{ ucfirst($barter->status) }}
                        @endswitch
                    </span>

                    <div class="barter-material">
                        <strong>Material yang diminta:</strong>
                        {{ $barter->requestedMaterial->name ?? 'Material tidak ditemukan' }}
                    </div>

                    <div class="barter-material">
                        <strong>Material yang ditawarkan:</strong>
                        {{ $barter->offeredMaterial->name ?? 'Material tidak ditemukan' }}
                    </div>

                    @if ($barter->message)
                        <p>
                            <strong>Pesan:</strong>
                            {{ $barter->message }}
                        </p>
                    @endif

                    <p>
                        <strong>Tanggal penawaran:</strong>
                        {{ $barter->created_at->format('d M Y, H:i') }}
                    </p>

                    <div class="barter-actions">

                        @if ($barter->status === 'pending')

                            <form
                                action="{{ route('barter.cancel', $barter->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin membatalkan penawaran barter ini?')"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn-barter-cancel">
                                    Batalkan Penawaran
                                </button>
                            </form>

                        @endif

                        @if ($barter->status === 'accepted')

                            <form
                                action="{{ route('barter.complete', $barter->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menyelesaikan transaksi barter ini?')"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn-barter-complete">
                                    Selesaikan Barter
                                </button>
                            </form>

                        @endif

                    </div>

                </div>

            @empty

                <div class="barter-empty">
                    <h3>Belum Ada Penawaran Barter Terkirim</h3>
                    <p>
                        Kamu belum pernah mengirimkan penawaran barter kepada pengguna lain.
                    </p>
                </div>

            @endforelse

        </div>

    </div>
</main>

@include('partials.footer')

</body>
</html>
