<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Aplikasi Mobile</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #222; }
        h1 { font-size: 18px; margin-bottom: 2px; }
        .subtitle { color: #555; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 6px; vertical-align: top; }
        th { background-color: #dbe4f0; text-align: left; }
        td.center, th.center { text-align: center; }
        td img.gambar { width: 55px; height: 55px; }
    </style>
</head>
<body>
    <h1>Laporan Data Aplikasi Mobile</h1>
    <p class="subtitle">UAS Rekayasa Web &mdash; NIM 251011700223 &middot; Dicetak pada {{ now()->format('d-m-Y H:i') }} WIB &middot; Total data: {{ $aplikasiMobiles->count() }}</p>

    <table>
        <thead>
            <tr>
                <th class="center" style="width: 30px;">No</th>
                <th class="center" style="width: 60px;">ID Aplikasi</th>
                <th class="center" style="width: 70px;">Gambar</th>
                <th style="width: 130px;">Nama Aplikasi</th>
                <th style="width: 110px;">Developer</th>
                <th class="center" style="width: 55px;">Versi</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($aplikasiMobiles as $aplikasi)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td class="center">{{ $aplikasi->id_aplikasi }}</td>
                    <td class="center">
                        <img src="{{ $aplikasi->gambar_path }}" alt="" class="gambar">
                    </td>
                    <td>{{ $aplikasi->nama_aplikasi }}</td>
                    <td>{{ $aplikasi->developer }}</td>
                    <td class="center">{{ $aplikasi->versi }}</td>
                    <td>{{ $aplikasi->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">Belum ada data aplikasi mobile.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
