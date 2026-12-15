<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Transaksi Barter | ReKeep</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/materials.css') }}">
    <link rel="stylesheet" href="{{ asset('css/material-detail.css') }}">

    <style>
        .barter-section {
            padding: 50px 0;
        }

        .barter-heading {
            margin-bottom: 35px;
        }

        .barter-heading h1 {
            color: var(--dark-green);
            font-size: 32px;
            margin-bottom: 10px;
        }

        .barter-heading p {
            color: var(--muted);
        }

        .barter-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        .barter-tabs a {
            padding: 12px 20px;
            border-radius: 10px;
            background: #E2F4E7;
            color: var(--green);
            font-weight: 600;
            text-decoration: none;
        }

        .barter-tabs a.active {
            background: var(--green);
            color: white;
        }

        .barter-group {
            margin-bottom: 45px;
        }

        .barter-group h2 {
            color: var(--dark-green);
            margin-bottom: 20px;
            font-size: 23px;
        }

        .barter-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 25px;
        }

        .barter-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 25px;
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

        .status-pending {
            background: #FFF3CD;
            color: #856404;
        }

        .status-accepted {
            background: #D4EDDA;
            color: #155724;
        }

        .status-rejected {
            background: #F8D7DA;
            color: #721C24;
        }

        .status-completed {
            background: #D1ECF1;
            color: #0C5460;
        }

        .status-cancelled {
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

        .barter-alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .barter-alert-success {
            background: #E8F8EE;
            color: #218348;
        }

        .barter-alert-danger {
            background: #FFF0F0;
            color: #D64545;
        }

        .barter-empty {
            background: white;
            border: 1px dashed var(--border);
            border-radius: 15px;
            padding: 35px;
            text-align: center;
            color: var(--muted);
        }

        @media(max-width: 768px) {
            .barter-grid {
                grid-template-columns: 1fr;
            }

            .barter-heading h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

@include('partials.navbar')

<main class="container barter-section">

    {{-- HEADER --}}
    <div class="barter-heading">
        <span class="eyebrow">REKEEP MARKETPLACE</span>

        <h1>♻ Transaksi Barter</h1>

        <p>
            Tukarkan material yang kamu miliki dengan material
            yang kamu butuhkan.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="barter-alert barter-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="barter-alert barter-alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="barter-alert barter-alert-danger">
            <strong>Terjadi kesalahan:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- TAB --}}
    <div class="barter-tabs">
        <a href="#incoming" class="active">
            Penawaran Masuk
        </a>

        <a href="#outgoing">
            Penawaran Terkirim
        </a>
    </div>

    {{-- ================================= --}}
    {{-- PENAWARAN MASUK --}}
    {{-- ================================= --}}
    <section class="barter-group" id="incoming">

        <h2>📥 Penawaran Barter Masuk</h2>

        @forelse($incoming as $barter)

            <div class="barter-card">

                <h3>
                    {{ $barter->sender->name ?? 'Pengguna' }}
                    menawarkan pertukaran material
                </h3>

                <span class="barter-status
                    @if($barter->status === 'pending')
                        status-pending
                    @elseif($barter->status === 'accepted')
                        status-accepted
                    @elseif($barter->status === 'rejected')
                        status-rejected
                    @elseif($barter->status === 'completed')
                        status-completed
                    @else
                        status-cancelled
                    @endif
                ">
                    {{ ucfirst($barter->status) }}
                </span>

                <div class="barter-material">
                    <strong>Material yang Kamu Miliki</strong>

                    {{ $barter->requestedMaterial->name ?? 'Material' }}
                </div>

                <div class="barter-material">
                    <strong>Material yang Ditawarkan</strong>

                    {{ $barter->offeredMaterial->name ?? 'Material' }}
                </div>

                <p>
                    <strong>Pesan Penawaran:</strong>
                    {{ $barter->message ?? 'Tidak ada pesan.' }}
                </p>

                <p>
                    <strong>Tanggal Penawaran:</strong>
                    {{ $barter->created_at->format('d M Y H:i') }}
                </p>

                @if($barter->status === 'pending')

                    <div class="barter-actions">

                        <form
                            action="{{ route('barter.accept', $barter->id) }}"
                            method="POST"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="btn-barter-accept"
                            >
                                ✓ Terima Barter
                            </button>
                        </form>

                        <form
                            action="{{ route('barter.reject', $barter->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menolak penawaran barter ini?')"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="btn-barter-reject"
                            >
                                ✕ Tolak Barter
                            </button>
                        </form>

                    </div>

                @elseif($barter->status === 'accepted')

                    <div class="barter-actions">

                        <form
                            action="{{ route('barter.complete', $barter->id) }}"
                            method="POST"
                            onsubmit="return confirm('Pastikan pertukaran material sudah dilakukan sebelum menyelesaikan transaksi.')"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="btn-barter-complete"
                            >
                                ✓ Selesaikan Barter
                            </button>
                        </form>

                    </div>

                @endif

            </div>

        @empty

            <div class="barter-empty">
                <h3>Belum Ada Penawaran Masuk</h3>

                <p>
                    Penawaran barter dari pengguna lain
                    akan muncul di sini.
                </p>
            </div>

        @endforelse

    </section>

    {{-- ================================= --}}
    {{-- PENAWARAN TERKIRIM --}}
    {{-- ================================= --}}
    <section class="barter-group" id="outgoing">

        <h2>📤 Penawaran Barter Terkirim</h2>

        @forelse($outgoing as $barter)

            <div class="barter-card">

                <h3>
                    Penawaran kepada
                    {{ $barter->receiver->name ?? 'Pengguna' }}
                </h3>

                <span class="barter-status
                    @if($barter->status === 'pending')
                        status-pending
                    @elseif($barter->status === 'accepted')
                        status-accepted
                    @elseif($barter->status === 'rejected')
                        status-rejected
                    @elseif($barter->status === 'completed')
                        status-completed
                    @else
                        status-cancelled
                    @endif
                ">
                    {{ ucfirst($barter->status) }}
                </span>

                <div class="barter-material">
                    <strong>Material yang Kamu Minta</strong>

                    {{ $barter->requestedMaterial->name ?? 'Material' }}
                </div>

                <div class="barter-material">
                    <strong>Material yang Kamu Tawarkan</strong>

                    {{ $barter->offeredMaterial->name ?? 'Material' }}
                </div>

                <p>
                    <strong>Pesan Penawaran:</strong>
                    {{ $barter->message ?? 'Tidak ada pesan.' }}
                </p>

                <p>
                    <strong>Tanggal Penawaran:</strong>
                    {{ $barter->created_at->format('d M Y H:i') }}
                </p>

                @if($barter->status === 'pending')

                    <div class="barter-actions">

                        <form
                            action="{{ route('barter.cancel', $barter->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin membatalkan penawaran barter ini?')"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="btn-barter-cancel"
                            >
                                Batalkan Penawaran
                            </button>
                        </form>

                    </div>

                @elseif($barter->status === 'accepted')

                    <div class="barter-actions">

                        <form
                            action="{{ route('barter.complete', $barter->id) }}"
                            method="POST"
                            onsubmit="return confirm('Pastikan pertukaran material sudah dilakukan sebelum menyelesaikan transaksi.')"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="btn-barter-complete"
                            >
                                ✓ Selesaikan Barter
                            </button>
                        </form>

                    </div>

                @endif

            </div>

        @empty

            <div class="barter-empty">
                <h3>Belum Ada Penawaran Terkirim</h3>

                <p>
                    Penawaran barter yang kamu kirim
                    akan muncul di sini.
                </p>
            </div>

        @endforelse

    </section>

</main>

@include('partials.footer')

</body>
</html>
