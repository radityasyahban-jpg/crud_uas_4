
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Workshop IT</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #ddd;
            text-align: center;
        }

        td {
            vertical-align: middle;
        }
    </style>
</head>

<body>

    <h2>DATA WORKSHOP IT</h2>
    <p>Daftar Kegiatan Workshop Teknologi Informasi</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Workshop</th>
                <th>Tema</th>
                <th>Pembicara</th>
                <th>Lokasi</th>
                <th>Tanggal</th>
                <th>Penyelenggara</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($workshops as $index => $workshop)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>WS{{ str_pad($workshop->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $workshop->tema }}</td>
                    <td>{{ $workshop->pembicara }}</td>
                    <td>{{ $workshop->lokasi }}</td>
                    <td>{{ $workshop->tanggal }}</td>
                    <td>{{ $workshop->penyelenggara }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">
                        Belum ada data workshop.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
