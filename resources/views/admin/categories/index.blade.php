<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - ReKeep</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>       
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #FAFAF2;
            padding: 35px 30px;
            color: #35443A;
            min-height: 80vh;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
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

        .card {
            background: #FFFFFF;
            border: 1px solid #E5EAE3;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 25px rgba(16, 59, 39, 0.08);
            overflow-x: auto;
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

        @media (max-width: 600px) {
            body {
                padding: 20px 15px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <div>
                <h1>Kelola Kategori</h1>
                <p class="subtitle">
                    Kelola kategori material ReKeep.
                </p>
            </div>

            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                + Tambah Kategori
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
                                <div class="actions">

                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada kategori material.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

    </div>

@include('partials.footer')

</body>

</html>