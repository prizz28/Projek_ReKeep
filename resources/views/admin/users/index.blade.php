<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - ReKeep</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <style>
        /* Manajemen Pengguna */
        .user-table {
            min-width: 850px;
        }

        .user-table th,
        .user-table td {
            white-space: nowrap;
        }

        .user-name {
            color: var(--primary-dark);
            font-weight: 800;
        }

        .role {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            background: var(--primary-light);
            color: var(--primary-dark);
            font-size: 11px;
            font-weight: 800;
        }

        .user-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .user-btn {
            display: inline-block;
            padding: 8px 13px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-family: inherit;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s ease;
        }

        .user-btn-edit {
            background: #FFF3D5;
            color: #8A6500;
        }

        .user-btn-edit:hover {
            background: #FFE6A8;
        }

        .user-btn-delete {
            background: #FCE8E8;
            color: #C0392B;
        }

        .user-btn-delete:hover {
            background: #F7D4D4;
        }

        .user-alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
            font-weight: 700;
        }

        .user-alert-success {
            background: #E5F5E9;
            color: #328052;
        }

        .user-alert-error {
            background: #FCE8E8;
            color: #C34D4D;
        }

        .user-pagination {
            margin-top: 22px;
        }

        .user-count {
            color: var(--primary);
            font-weight: 800;
        }

        @media (max-width: 600px) {
            .user-actions {
                flex-wrap: wrap;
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

                <a href="{{ route('admin.users.index') }}" class="nav-link active">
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
                    <h1 class="page-title">Manajemen Pengguna</h1>

                    <p class="page-subtitle">
                        Kelola seluruh akun pengguna ReKeep.
                    </p>
                </div>

                <div class="admin-badge">
                    ADMIN PANEL
                </div>

            </header>

            <!-- NOTIFIKASI -->
            @if(session('success'))
                <div class="user-alert user-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="user-alert user-alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <!-- DAFTAR PENGGUNA -->
            <section class="content-card">

                <div class="card-heading">
                    <h3>Daftar Pengguna</h3>

                    <span class="view-link">
                        Total {{ number_format($users->total()) }} Pengguna
                    </span>
                </div>

                <div class="table-wrapper">

                    <table class="user-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>No. HP</th>
                                <th>Role</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($users as $index => $user)

                                <tr>

                                    <td>
                                        {{ $users->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <strong class="user-name">
                                            {{ $user->name }}
                                        </strong>
                                    </td>

                                    <td>{{ $user->email }}</td>

                                    <td>{{ $user->phone ?? '-' }}</td>

                                    <td>
                                        <span class="role">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $user->created_at->format('d/m/Y') }}
                                    </td>

                                    <td>
                                        <div class="user-actions">

                                            <a href="{{ route('admin.users.edit', $user) }}" class="user-btn user-btn-edit">
                                                Edit
                                            </a>

                                            @if($user->id !== auth()->id())

                                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="user-btn user-btn-delete">
                                                        Hapus
                                                    </button>

                                                </form>

                                            @else

                                                <span class="role">Akun Anda</span>

                                            @endif

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="empty-state">
                                        Belum ada pengguna.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="user-pagination">
                    {{ $users->links() }}
                </div>

            </section>

        </main>

    </div>

    @include('partials.footer')

</body>

</html>