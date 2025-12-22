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
    <h2>Laporan Data Mentor</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                 <th>Tanggal Lahir</th>
                  <th>No Hp</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mentors as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama}}</td>
                <td>{{ $item->alamat }}</td>
                <td>{{ $item->tanggal_lahir }}</td>
                <td>{{ $item->nomor_hp }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>


cetak-suplier.blade.php