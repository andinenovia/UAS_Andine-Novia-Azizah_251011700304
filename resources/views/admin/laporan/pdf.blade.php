<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Jadwal Pertandingan ArenaMatch</title>

    <style>
        @page {
            margin: 35px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #29243A;
        }

        .header {
            background: #29243A;
            color: white;
            padding: 20px;
            text-align: center;
            border-bottom: 5px solid #E84393;
        }

        .header h1 {
            font-size: 23px;
            margin: 0 0 5px;
            letter-spacing: 2px;
        }

        .header p {
            color: #F5C9DF;
            font-size: 10px;
            margin: 0;
        }

        .report-info {
            margin-top: 22px;
            margin-bottom: 18px;
            width: 100%;
        }

        .report-info td {
            border: none;
            padding: 4px 0;
            font-size: 10px;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #C21870;
            margin-bottom: 10px;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            background: #C21870;
            color: white;
            padding: 10px 7px;
            font-size: 9px;
            text-align: center;
            border: 1px solid #C21870;
        }

        .data-table td {
            border: 1px solid #E8DDE8;
            padding: 9px 7px;
            text-align: center;
            font-size: 9px;
        }

        .data-table tr:nth-child(even) {
            background: #FFF2F8;
        }

        .empty {
            padding: 20px !important;
            color: #888;
        }

        .footer {
            margin-top: 25px;
            padding-top: 10px;
            border-top: 2px solid #E84393;
            text-align: center;
            color: #777;
            font-size: 9px;
        }

        .total {
            margin-top: 15px;
            padding: 10px;
            background: #FFF0F7;
            border-left: 4px solid #E84393;
            font-weight: bold;
            color: #29243A;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>ARENAMATCH</h1>
        <p>SPORT EVENT MANAGEMENT</p>
        <p>LAPORAN DATA JADWAL PERTANDINGAN</p>
    </div>

    <table class="report-info">
        <tr>
            <td width="50%">
                <strong>Nama Laporan:</strong> Jadwal Pertandingan
            </td>
            <td width="50%" align="right">
                <strong>Tanggal Cetak:</strong>
                {{ now()->format('d-m-Y H:i') }}
            </td>
        </tr>
    </table>

    <div class="section-title">
        DAFTAR JADWAL PERTANDINGAN
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">ID Event</th>
                <th width="23%">Nama Event</th>
                <th width="13%">Tanggal</th>
                <th width="20%">Tempat</th>
                <th width="27%">Penanggung Jawab</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pertandingans as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->id_event }}</td>
                    <td>{{ $item->nama_event }}</td>
                    <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                    <td>{{ $item->tempat }}</td>
                    <td>{{ $item->penanggung_jawab }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">
                        Belum ada data pertandingan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">
        Total Jadwal Pertandingan: {{ $pertandingans->count() }} Event
    </div>

    <div class="footer">
        Dokumen ini dibuat secara otomatis melalui sistem ArenaMatch.
        <br>
        © {{ date('Y') }} ArenaMatch - Sport Event Management
    </div>

</body>
</html>
