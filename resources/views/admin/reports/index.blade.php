<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan ReKeep - Admin</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        h1 {
            font-size: 26px;
            font-weight: 700;
            color: #103B27;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #7B897F;
            font-size: 14px;
        }

        .report-section {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .report-description {
            color: #7B897F;
            font-size: 13px;
            margin-top: 5px;
        }

        .report-filter {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-top: 22px;
        }

        .report-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .report-field label {
            color: #35443A;
            font-size: 13px;
            font-weight: 600;
        }

        .report-field select {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #E5EAE3;
            border-radius: 8px;
            background: #FFFFFF;
            color: #35443A;
            font-size: 13px;
            outline: none;
        }

        .report-field select:focus {
            border-color: #269B55;
            box-shadow: 0 0 0 3px rgba(38, 155, 85, 0.1);
        }

        .report-field select:disabled {
            background: #F3F5F1;
            color: #A0AAA2;
            cursor: not-allowed;
        }

        .report-filter-description {
            color: #7B897F;
            font-size: 12px;
            margin-top: 18px;
        }

        .report-form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #E5EAE3;
        }

        .report-form-footer p {
            color: #7B897F;
            font-size: 12px;
        }

        .btn-export {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 18px;
            border: none;
            border-radius: 8px;
            background: #269B55;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn-export:hover {
            background: #103B27;
        }

        .report-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 18px;
        }

        .report-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border: 1px solid #E5EAE3;
            border-radius: 10px;
            background: #FFFFFF;
            transition: .2s ease;
        }

        .report-item:hover {
            background: #FAFCF8;
            border-color: #C9E7D2;
        }

        .report-number {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #E5F3E9;
            color: #269B55;
            font-size: 13px;
            font-weight: 700;
        }

        .report-item-content h4 {
            color: #103B27;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .report-item-content p {
            color: #7B897F;
            font-size: 12px;
            line-height: 1.5;
        }

        .report-item-content {
            flex: 1;
        }

        .report-item-status {
            color: #269B55;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .report-note {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 18px;
            padding: 13px 15px;
            border-radius: 8px;
            background: #E5F3E9;
            color: #247548;
            font-size: 12px;
            line-height: 1.6;
        }

        .report-alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
            background: #FCE8E6;
            color: #C0392B;
            border: 1px solid #F3D0CC;
        }

        .report-alert p {
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .report-filter {
                grid-template-columns: 1fr;
            }

            .report-form-footer {
                align-items: stretch;
                flex-direction: column;
            }

            .btn-export {
                width: 100%;
            }

            .report-item-status {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="dashboard-layout">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="brand">
                <div class="brand-icon">R</div>
                <span class="brand-name">ReKeep</span>
            </div>

            <div class="menu-label">MENU UTAMA</div>

            <nav class="nav-menu">

                <a href="{{ route('admin.dashboard') }}" class="nav-link">
                    <span class="nav-icon">▦</span>
                    <span class="nav-text">Dashboard</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="nav-link">
                    <span class="nav-icon">▤</span>
                    <span class="nav-text">Kategori</span>
                </a>

                <a href="{{ route('admin.dashboard') }}#latest-materials" class="nav-link">
                    <span class="nav-icon">♻</span>
                    <span class="nav-text">Material</span>
                </a>

                <a href="{{ route('admin.dashboard') }}#latest-requests" class="nav-link">
                    <span class="nav-icon">♧</span>
                    <span class="nav-text">Permintaan</span>
                </a>

                <a href="{{ route('admin.users.index') }}" class="nav-link">
                    <span class="nav-icon">♙</span>
                    <span class="nav-text">Pengguna</span>
                </a>

                <a href="{{ route('admin.reports.index') }}" class="nav-link active">
                    <span class="nav-icon">▧</span>
                    <span class="nav-text">Export Laporan</span>
                </a>

            </nav>

            <div class="sidebar-bottom">

                <div class="admin-profile">
                    <div class="profile-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="profile-info">
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>Administrator</span>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="nav-link"
                        style="width:100%; background:none; border:0; cursor:pointer; text-align:left;">
                        <span class="nav-icon">↪</span>
                        <span class="nav-text">Logout</span>
                    </button>
                </form>

            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">

            <header class="topbar">
                <div>
                    <h1 class="page-title">Laporan ReKeep</h1>
                    <p class="page-subtitle">
                        Kelola dan unduh rekap aktivitas ReKeep dalam format Excel.
                    </p>
                </div>

                <div class="admin-badge">ADMIN PANEL</div>
            </header>

            @if ($errors->any())
                <div class="report-alert">
                    <strong>Terjadi kesalahan</strong>

                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="report-section">

                <!-- FILTER PERIODE -->
                <section class="content-card">

                    <div class="card-heading">
                        <div>
                            <h3>Filter Periode Laporan</h3>
                            <p class="report-description">
                                Tentukan rentang data yang ingin dimasukkan ke laporan.
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('admin.reports.export') }}" method="GET">

                        <div class="report-filter">

                            <div class="report-field">
                                <label for="period">Periode Laporan</label>

                                <select name="period" id="period" required>
                                    <option value="all">Semua Data</option>
                                    <option value="month">Per Bulan</option>
                                    <option value="year">Per Tahun</option>
                                </select>
                            </div>

                            <div class="report-field" id="month-field">
                                <label for="month">Bulan</label>

                                <select name="month" id="month" disabled>
                                    @foreach (range(1, 12) as $number)
                                        <option value="{{ $number }}" @selected($number == now()->month)>
                                            {{ \Carbon\Carbon::create()->month($number)->translatedFormat('F') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="report-field" id="year-field">
                                <label for="year">Tahun</label>

                                <select name="year" id="year" disabled>
                                    @foreach (range(now()->year, 2020) as $number)
                                        <option value="{{ $number }}" @selected($number == now()->year)>
                                            {{ $number }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                        </div>

                        <p class="report-filter-description" id="period-description">
                            Semua data akan dimasukkan ke dalam laporan.
                        </p>

                        <div class="report-form-footer">
                            <p>File laporan akan dibuat dalam format .xlsx.</p>

                            <button type="submit" class="btn-export">
                                <span>&#8595;</span>
                                Export Excel
                            </button>
                        </div>

                    </form>

                </section>

                <!-- STRUKTUR LAPORAN -->
                <section class="content-card">

                    <div class="card-heading">
                        <div>
                            <h3>Struktur Laporan Excel</h3>
                            <p class="report-description">
                                Laporan terdiri dari lima sheet dengan kategori data berbeda.
                            </p>
                        </div>
                    </div>

                    <div class="report-list">

                        <article class="report-item">
                            <div class="report-number">01</div>

                            <div class="report-item-content">
                                <h4>Pengguna</h4>
                                <p>Identitas dan informasi akun pengguna ReKeep.</p>
                            </div>

                            <span class="report-item-status">Sheet 01</span>
                        </article>

                        <article class="report-item">
                            <div class="report-number">02</div>

                            <div class="report-item-content">
                                <h4>Material</h4>
                                <p>Data material yang diposting oleh pengguna.</p>
                            </div>

                            <span class="report-item-status">Sheet 02</span>
                        </article>

                        <article class="report-item">
                            <div class="report-number">03</div>

                            <div class="report-item-content">
                                <h4>Wanted Posts</h4>
                                <p>Daftar kebutuhan material dari pengguna.</p>
                            </div>

                            <span class="report-item-status">Sheet 03</span>
                        </article>

                        <article class="report-item">
                            <div class="report-number">04</div>

                            <div class="report-item-content">
                                <h4>Permintaan</h4>
                                <p>Riwayat permintaan material oleh pengguna.</p>
                            </div>

                            <span class="report-item-status">Sheet 04</span>
                        </article>

                        <article class="report-item">
                            <div class="report-number">05</div>

                            <div class="report-item-content">
                                <h4>Transaksi Selesai</h4>
                                <p>Rekap permintaan material dan transaksi barter yang selesai.</p>
                            </div>

                            <span class="report-item-status">Sheet 05</span>
                        </article>

                    </div>

                    <div class="report-note">
                        <span>&#8505;</span>
                        <p>
                            Setiap sheet berisi data sesuai periode laporan yang dipilih.
                            Pilihan Semua Data akan memasukkan seluruh data yang tersedia.
                        </p>
                    </div>

                </section>

            </div>

        </main>

    </div>

    @include('partials.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const period = document.getElementById('period');
            const monthField = document.getElementById('month-field');
            const yearField = document.getElementById('year-field');
            const monthSelect = document.getElementById('month');
            const yearSelect = document.getElementById('year');
            const description = document.getElementById('period-description');

            function updatePeriodFilter() {

                const value = period.value;

                monthField.style.display = 'none';
                yearField.style.display = 'none';

                monthSelect.disabled = true;
                yearSelect.disabled = true;

                if (value === 'all') {

                    description.textContent =
                        'Semua data akan dimasukkan ke dalam laporan.';

                } else if (value === 'month') {

                    monthField.style.display = 'flex';
                    yearField.style.display = 'flex';

                    monthSelect.disabled = false;
                    yearSelect.disabled = false;

                    description.textContent =
                        'Laporan berdasarkan bulan dan tahun yang dipilih.';

                } else if (value === 'year') {

                    yearField.style.display = 'flex';
                    yearSelect.disabled = false;

                    description.textContent =
                        'Laporan mencakup seluruh data pada tahun yang dipilih.';

                }
            }

            period.addEventListener('change', updatePeriodFilter);

            updatePeriodFilter();

        });
    </script>

</body>

</html>