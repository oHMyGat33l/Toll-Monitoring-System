<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kendaraan Gerbang Tol</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #333; }
        h2 { text-align: center; margin-bottom: 20px; font-size: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px 4px; text-align: center; }
        th { bg-color: #f2f2f2; font-weight: bold; font-size: 10px; }
        .sub-header { font-size: 9px; background-color: #f9f9f9; }
    </style>
</head>
<body>

    <h2>Laporan Kendaraan Gerbang Tol</h2>

    <table>
        <thead>
            <tr>
                <th rowspan="2" style="vertical-align: middle;">Tanggal</th>
                <th rowspan="2" style="vertical-align: middle;">Gerbang</th>
                <th rowspan="2" style="vertical-align: middle;">Shift</th>
                <th colspan="5">Volume Masuk (Golongan)</th>
                <th colspan="5">Volume Keluar (Golongan)</th>
                <th rowspan="2" style="vertical-align: middle;">Total Masuk</th>
                <th rowspan="2" style="vertical-align: middle;">Total Keluar</th>
                <th rowspan="2" style="vertical-align: middle;">Total Keseluruhan</th>
            </tr>
            <tr class="sub-header">
                <th>1</th><th>2</th><th>3</th><th>4</th><th>5</th>
                <th>1</th><th>2</th><th>3</th><th>4</th><th>5</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporans as $laporan)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($laporan->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $laporan->gerbang->nama_gerbang ?? 'N/A' }}</td>
                    <td>{{ $laporan->shift }}</td>
                    {{-- Golongan Masuk --}}
                    <td>{{ $laporan->gol1_masuk }}</td>
                    <td>{{ $laporan->gol2_masuk }}</td>
                    <td>{{ $laporan->gol3_masuk }}</td>
                    <td>{{ $laporan->gol4_masuk }}</td>
                    <td>{{ $laporan->gol5_masuk }}</td>
                    {{-- Golongan Keluar --}}
                    <td>{{ $laporan->gol1_keluar }}</td>
                    <td>{{ $laporan->gol2_keluar }}</td>
                    <td>{{ $laporan->gol3_keluar }}</td>
                    <td>{{ $laporan->gol4_keluar }}</td>
                    <td>{{ $laporan->gol5_keluar }}</td>
                    {{-- Total Summary --}}
                    <td><strong>{{ $laporan->total_masuk }}</strong></td>
                    <td><strong>{{ $laporan->total_keluar }}</strong></td>
                    <td><strong>{{ $laporan->total_keseluruhan }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>