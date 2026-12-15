<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Laporan Material ReKeep</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #24734c;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 25px;
        }

        .info {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #24734c;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f7f3;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 9px;
        }
    </style>
</head>

<body>

    <h1>ReKeep</h1>

    <div class="subtitle">
        Laporan Data Material yang Tidak Terpakai
    </div>

    <div class="info">
        <strong>Total Material:</strong>
        {{ $totalMaterials }}
        <br>

        <strong>Tanggal Cetak:</strong>
        {{ now()->format('d-m-Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Material</th>
                <th>Pemilik</th>
                <th>Kategori</th>
                <th>Jumlah</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($materials as $index => $material)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>{{ $material->name }}</td>

                    <td>{{ $material->user?->name ?? '-' }}</td>

                    <td>{{ $material->category?->name ?? '-' }}</td>

                    <td>
                        {{ number_format((float) $material->quantity, 2, ',', '.') }}
                        {{ $material->unit }}
                    </td>

                    <td>{{ ucfirst($material->method) }}</td>

                    <td>{{ ucfirst($material->status) }}</td>

                    <td>{{ $material->created_at?->format('d-m-Y') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center;">
                        Belum ada data material.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak secara otomatis oleh Sistem ReKeep.
    </div>

</body>

</html>