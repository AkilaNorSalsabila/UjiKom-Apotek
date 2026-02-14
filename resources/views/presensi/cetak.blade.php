<!DOCTYPE html>
<html>
<head>
    <title>Laporan Presensi - {{ auth()->user()->nama_lengkap }}</title>
    <style>
        body { font-family: sans-serif; line-height: 1.4; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 8px; font-size: 11px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .info { margin-bottom: 15px; font-size: 12px; }
        .info table { border: none; margin-top: 0; }
        .info td { border: none; padding: 2px 0; }
        .badge { padding: 2px 5px; border-radius: 3px; font-weight: bold; }
        .footer { margin-top: 30px; text-align: right; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin-bottom: 5px;">REKAPITULASI PRESENSI MAHASISWA</h2>
        <p style="margin: 0;">Politeknik Negeri Jember</p>
    </div>

    @if(auth()->user()->role == 'mahasiswa')
    <div class="info">
        <table>
            <tr>
                <td width="100"><strong>Nama</strong></td>
                <td>: {{ auth()->user()->nama_lengkap }}</td>
            </tr>
            <tr>
                <td><strong>NIM</strong></td>
                <td>: {{ auth()->user()->username }}</td>
            </tr>
            <tr>
                <td><strong>Tanggal Cetak</strong></td>
                <td>: {{ date('d-m-Y H:i') }}</td>
            </tr>
        </table>
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th width="100">Tanggal</th>
                @if(auth()->user()->role == 'admin')
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                @endif
                <th>Mata Kuliah</th>
                <th width="80">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data_presensi as $index => $p)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $p->hari }}, {{ date('d-m-Y', strtotime($p->tanggal)) }}</td>
                @if(auth()->user()->role == 'admin')
                    <td>{{ $p->NIM }}</td>
                    <td>{{ optional($p->mahasiswa)->Nama }}</td>
                @endif
                <td>{{ optional($p->matakuliah)->Nama_mk }}</td>
                <td style="text-align: center;">{{ $p->status_kehadiran }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="{{ auth()->user()->role == 'admin' ? 6 : 4 }}" style="text-align: center;">
                    Tidak ada data presensi ditemukan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak secara otomatis oleh Sistem Informasi Akademik pada {{ date('d/m/Y') }}</p>
    </div>
</body>
</html>