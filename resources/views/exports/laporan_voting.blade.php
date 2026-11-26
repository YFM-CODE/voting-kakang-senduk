<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Voting Kakang Senduk</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #1e293b;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #334155;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p {
            margin: 4px 0 0;
            font-size: 11px;
            color: #64748b;
        }
        h2 {
            font-size: 14px;
            margin-top: 20px;
            margin-bottom: 8px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f1f5f9;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Hasil Perolehan Suara Kakang &amp; Senduk</h1>
        <p>Dicetak pada: {{ $tanggalCetak }} WIB</p>
    </div>

    <h2>A. Klasemen Kategori Kakang (Total: {{ $totalSuaraKakang }} Suara)</h2>
    <table>
        <thead>
            <tr>
                <th class="text-center" width="12%">Peringkat</th>
                <th width="18%">No. Peserta</th>
                <th>Nama Lengkap</th>
                <th>Asal Instansi</th>
                <th class="text-right" width="16%">Jumlah Suara</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($klasemenKakang as $index => $item)
                <tr>
                    <td class="text-center">#{{ $index + 1 }}</td>
                    <td>{{ $item->nomor_peserta }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->asal_instansi }}</td>
                    <td class="text-right">{{ $item->votings_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data kontestan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>B. Klasemen Kategori Senduk (Total: {{ $totalSuaraSenduk }} Suara)</h2>
    <table>
        <thead>
            <tr>
                <th class="text-center" width="12%">Peringkat</th>
                <th width="18%">No. Peserta</th>
                <th>Nama Lengkap</th>
                <th>Asal Instansi</th>
                <th class="text-right" width="16%">Jumlah Suara</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($klasemenSenduk as $index => $item)
                <tr>
                    <td class="text-center">#{{ $index + 1 }}</td>
                    <td>{{ $item->nomor_peserta }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->asal_instansi }}</td>
                    <td class="text-right">{{ $item->votings_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data kontestan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
