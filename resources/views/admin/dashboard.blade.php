
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - ReKeep</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <style>
        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-download-pdf {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 18px;
            background: #198754;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s ease;
        }

        .btn-download-pdf:hover {
            background: #146c43;
        }

        @media (max-width: 600px) {
            .topbar-actions {
                margin-top: 15px;
            }
        }
    </style>
</head>

<body>

    <div class="dashboard-layout" id="dashboard-top">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="brand">
                <div class="brand-icon">R</div>
                <span class="brand-name">ReKeep</span>
            </div>

            <div class="menu-label">MENU UTAMA</div>

            <nav class="nav-menu">

                <a href="{{ route('admin.dashboard') }}#dashboard-top" class="nav-link active">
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

            <!-- HEADER -->
            <header class="topbar">

                <div>
                    <h1 class="page-title">Dashboard</h1>

                    <p class="page-subtitle">
                        Ringkasan aktivitas platform ReKeep.
                    </p>
                </div>

                <!-- TOMBOL DOWNLOAD PDF -->
                <div class="topbar-actions">

                    <a href="{{ route('admin.reports.materials.pdf') }}"
                        class="btn-download-pdf">
                        <span>📄</span>
                        <span>Download Laporan PDF</span>
                    </a>

                    <div class="admin-badge">
                        ADMIN PANEL
                    </div>
                </div>

            </header>


            <!-- WELCOME -->
            <section class="welcome-card">

                <div class="welcome-decoration">♻</div>

                <h2>
                    Halo, {{ auth()->user()->name }}!
                </h2>

                <p>
                    Selamat datang di dashboard ReKeep.
                    Mari bersama mengelola material yang masih memiliki
                    nilai dan manfaat untuk digunakan kembali.
                </p>

            </section>


                <!-- TOMBOL DOWNLOAD PDF -->
                <div class="topbar-actions">

                    <a href="{{ route('admin.reports.materials.pdf') }}"
                        class="btn-download-pdf">
                        <span>📄</span>
                        <span>Download Laporan PDF</span>
                    </a>

                    <div class="admin-badge">
                        ADMIN PANEL
                    </div>
            <!-- STATISTICS -->
            <h2 class="section-heading">Statistik ReKeep</h2>

            <section class="stats-grid">

                <!-- TOTAL PENGGUNA -->
                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Pengguna</span>
                        <div class="stat-icon icon-blue">♙</div>
                    </div>

                    <div class="stat-number">
                        {{ number_format($totalUsers) }}
                    </div>
                </div>

                <!-- TOTAL KATEGORI -->
                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Kategori</span>
                        <div class="stat-icon icon-yellow">▤</div>
                    </div>

                    <div class="stat-number">
                        {{ number_format($totalCategories) }}
                    </div>
                </div>

                <!-- TOTAL MATERIAL -->
                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Material</span>
                        <div class="stat-icon icon-green">♻</div>
                    </div>

                    <div class="stat-number">
                        {{ number_format($totalMaterials) }}
                    </div>
                </div>

                <!-- MATERIAL TERSEDIA -->
                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Material Tersedia</span>
                        <div class="stat-icon icon-red">✓</div>
                    </div>

                    <div class="stat-number">
                        {{ number_format($totalAvailableMaterials) }}
                    </div>
                </div>

                <!-- TOTAL PERMINTAAN -->
                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Permintaan</span>
                        <div class="stat-icon icon-blue">♧</div>
                    </div>

                    <div class="stat-number">
                        {{ number_format($totalRequests) }}
                    </div>
                </div>

            </section>


            <!-- LATEST MATERIALS -->
            <section class="content-card" id="latest-materials">

                <div class="card-heading">
                    <h3>Material</h3>
                </div>

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>Nama Material</th>
                                <th>Pemilik</th>
                                <th>Kategori</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($latestMaterials as $material)

                                @php
                                    $materialStatus = strtolower($material->status);
                <!-- TOMBOL DOWNLOAD PDF -->
                <div class="topbar-actions">

                    <a href="{{ route('admin.reports.materials.pdf') }}"
                        class="btn-download-pdf">
                        <span>📄</span>
                        <span>Download Laporan PDF</span>
                    </a>

                    <div class="admin-badge">
                        ADMIN PANEL
                    </div>
                                    $materialStatusLabel = [
                                        'available' => 'Tersedia',
                                        'reserved' => 'Dipesan',
                                        'unavailable' => 'Tidak Tersedia',
                                    ][$materialStatus] ?? ucfirst($materialStatus);
                                @endphp

                                <tr>

                                    <td>
                                        <strong>{{ $material->name }}</strong>
                                    </td>

                                    <td>
                                        {{ $material->user?->name ?? 'Pengguna tidak ditemukan' }}
                                    </td>

                                    <td>
                                        {{ $material->category?->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ number_format((float) $material->quantity, 0, ',', '.') }}
                                        {{ $material->unit }}
                                    </td>

                                    <td>
                                        <span class="status status-{{ $materialStatus }}">
                                            {{ $materialStatusLabel }}
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="empty-state">
                                        Belum ada material yang ditambahkan.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>


            <!-- LATEST REQUESTS -->
            <section class="content-card" id="latest-requests">

                <div class="card-heading">
                    <h3>Permintaan</h3>
                </div>

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>Pengguna</th>
                                <th>Material</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($latestRequests as $request)

                                @php
                                    $requestStatus = strtolower($request->status);

                                    $requestStatusLabel = [
                                        'pending' => 'Menunggu',
                                        'approved' => 'Disetujui',
                                        'rejected' => 'Ditolak',
                                        'completed' => 'Selesai',
                                        'accepted' => 'Diterima',
                                        'cancelled' => 'Dibatalkan',
                                    ][$requestStatus] ?? ucfirst($requestStatus);
                                @endphp

                                <tr>

                                    <td>
                                        {{ $request->user?->name ?? 'Pengguna tidak ditemukan' }}
                                    </td>

                                    <td>
                                        {{ $request->material?->name ?? 'Material tidak ditemukan' }}
                                    </td>

                                    <td>
                                        {{ number_format((float) $request->quantity, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="status status-{{ $requestStatus }}">
                                            {{ $requestStatusLabel }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $request->created_at->format('d/m/Y') }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="empty-state">
                                        Belum ada permintaan material.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>

        </main>

    </div>

    @include('partials.footer')

</body>

</html>
F