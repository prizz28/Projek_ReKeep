<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - ReKeep</title>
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

        .btn {
            display: inline-block;
            padding: 10px 17px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: .2s ease;
        }

        .btn-primary {
            background: #269B55;
            color: white;
        }

        .btn-primary:hover {
            background: #103B27;
        }

        .btn-edit {
            background: #FFF3CC;
            color: #8A6500;
        }

        .btn-edit:hover {
            background: #FFE49A;
        }

        .btn-delete {
            background: #FCE8E6;
            color: #C0392B;
        }

        .btn-delete:hover {
            background: #F8D1CD;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #E5EAE3;
            font-size: 13px;
        }

        th {
            color: #7B897F;
            font-size: 12px;
            font-weight: 600;
            background: #FAFAF2;
        }

        td {
            color: #35443A;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #FAFCF8;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .success {
            background: #E5F3E9;
            color: #247548;
            border: 1px solid #C9E7D2;
        }

        .error {
            background: #FCE8E6;
            color: #C0392B;
            border: 1px solid #F3D0CC;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .empty {
            text-align: center;
            color: #7B897F;
            padding: 30px;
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

                <a href="{{ route('admin.categories.index') }}" class="nav-link active">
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
                    <h1 class="page-title">Kelola Kategori</h1>
                    <p class="page-subtitle">
                        Kelola kategori material yang tersedia di ReKeep.
                    </p>
                </div>

                <div class="admin-badge">ADMIN PANEL</div>
            </header>

            @if(session('success'))
                <div class="alert success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert error">
                    {{ session('error') }}
                </div>
            @endif

            <section class="content-card">

                <div class="card-heading">
                    <h3>Daftar Kategori</h3>

                    <a href="{{ route('admin.categories.create') }}" class="btn-add-category">
                        + Tambah Kategori
                    </a>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th>Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($categories as $category)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <strong>{{ $category->name }}</strong>
                                    </td>

                                    <td>
                                        {{ $category->description ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $category->created_at->format('d/m/Y') }}
                                    </td>

                                    <td>
                                        <div class="category-actions">

                                            <a href="{{ route('admin.categories.edit', $category->id) }}"
                                                class="btn-edit-category">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn-delete-category">
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="5" class="empty-state">
                                        Belum ada kategori material.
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