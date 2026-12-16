<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Menu SINGGAH</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #194619;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #506956;
            margin-bottom: 4px;
        }

        .header p {
            margin: 3px 0;
        }

        .info {
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #506956;
            color: white;
            padding: 8px 5px;
            text-align: center;
        }

        td {
            border: 1px solid #ddd;
            padding: 6px 5px;
            vertical-align: middle;
        }

        tr:nth-child(even) {
            background-color: #f5f7f4;
        }

        .foto {
            width: 65px;
            height: 55px;
            object-fit: cover;
        }

        .center {
            text-align: center;
        }

        .harga {
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <div class="header">
    <img
        src="{{ public_path('images/logo-lengkap.png') }}"
        style="width: 150px; height: 150px; object-fit: contain;"
    >
        <h3>LAPORAN DATA MENU RESTORAN</h3>
    </div>

    <div class="info">
        <strong>Tanggal:</strong> {{ now()->format('d-m-Y H:i') }}<br>
        <strong>Total Menu:</strong> {{ $menus->count() }} Menu
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Level Pedas</th>
                <th>Level Manis</th>
                <th>Status</th>
                <th>Deskripsi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($menus as $menu)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>

                    <td class="center">
                        @if ($menu->gambar && file_exists(public_path('storage/' . $menu->gambar)))
                            <img
                                src="{{ public_path('storage/' . $menu->gambar) }}"
                                class="foto"
                            >
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $menu->nama_menu }}</td>
                    <td>{{ $menu->kategori }}</td>
                    <td class="harga">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                    <td class="center">{{ $menu->level_pedas }}</td>
                    <td class="center">{{ $menu->level_manis }}</td>
                    <td class="center">{{ $menu->status }}</td>
                    <td>{{ $menu->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="center">Belum ada data menu.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>