<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan User SINGGAH</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #194619;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #506956;
            margin-bottom: 4px;
        }

        .header p {
            margin: 3px 0;
        }

        .info {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #506956;
            color: white;
            padding: 10px 8px;
            text-align: center;
        }

        td {
            border: 1px solid #ddd;
            padding: 9px 8px;
        }

        tr:nth-child(even) {
            background-color: #f5f7f4;
        }

        .center {
            text-align: center;
        }
    </style>
</head>

<body>
    <<div class="header">
    <img
        src="{{ public_path('images/logo-lengkap.png') }}"
        style="width: 150px; height: 150px; object-fit: contain;"
    >
        <h3>LAPORAN DATA PENGGUNA</h3>
    </div>

    <div class="info">
        <strong>Tanggal Cetak:</strong> {{ now()->format('d-m-Y H:i') }}<br>
        <strong>Total Pengguna:</strong> {{ $users->count() }} User
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Lengkap</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Tanggal Registrasi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->email }}</td>
                    <td class="center">{{ strtoupper($user->role) }}</td>
                    <td class="center">
                        {{ $user->created_at->format('d-m-Y') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">
                        Belum ada data pengguna.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>