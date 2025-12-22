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
    <h2>Laporan Data Lamaran</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lowongan</th>
                <th>Nama</th>
                  <th>Email</th>
                  <th>No Hp</th>
                  <th>Cv</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($lamarans as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama_lowongan}}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->email }}</td>
                <td>{{ $item->no_hp }}</td>
                <td>{{ $item->cv }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>


