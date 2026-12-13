<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - ReKeep</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f3f7f4;
            color: #263c32;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 12px;
        }

        h1 {
            margin: 0 0 8px;
        }

        .subtitle {
            color: #75877d;
        }

        .back {
            color: #24764e;
            text-decoration: none;
            font-weight: bold;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 14px;
            border: 1px solid #e2ebe5;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #edf1ee;
        }

        th {
            color: #648072;
            font-size: 13px;
        }

        .btn {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }

        .edit {
            background: #e6f2e9;
            color: #24764e;
        }

        .delete {
            background: #fdeaea;
            color: #c03939;
        }

        .alert {
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .success {
            background: #e4f5e9;
            color: #24764e;
        }

        .error {
            background: #fdeaea;
            color: #c03939;
        }

        .role {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            background: #edf2ee;
        }

        .pagination {
            margin-top: 20px;
        }

        .actions {
            display: flex;
            gap: 7px;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <div>
                <h1>Manajemen Pengguna</h1>
                <p class="subtitle">
                    Kelola seluruh akun pengguna ReKeep.
                </p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="back">
                ← Kembali ke Dashboard
            </a>
        </div>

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

        <div class="card">

            <h3>Daftar Pengguna ({{ $users->total() }})</h3>

            <table>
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
                            <td>{{ $users->firstItem() + $index }}</td>

                            <td>
                                <strong>{{ $user->name }}</strong>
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
                                <div class="actions">

                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn edit">
                                        Edit
                                    </a>

                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn delete">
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
                            <td colspan="7" style="text-align:center;">
                                Belum ada pengguna.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

            <div class="pagination">
                {{ $users->links() }}
            </div>

        </div>

    </div>

@include('partials.footer')

</body>

</html>