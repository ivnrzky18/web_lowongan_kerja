<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Supplier</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            text-transform: uppercase;
        }

        tr:nth-child(even) {
            background-color: #fafafa;
        }
    </style>
</head>
<body>
    <h2>Laporan Data Lowongan</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lowongan</th>
                <th>Perusahaan</th>
                  <th>Lokasi</th>
                  <th>Tipe pekerjaan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($lowongan_models as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->judul}}</td>
                <td>{{ $item->perusahaan }}</td>
                <td>{{ $item->lokasi }}</td>
                <td>{{ $item->tipe_pekerjaan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>


