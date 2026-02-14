<!DOCTYPE html>
<html>
<head>
    <title>Laporan Jadwal Kuliah - Politeknik Negeri Jember</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; margin: 20px; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; font-size: 11px; }
        th { background-color: #f2f2f2; text-transform: uppercase; }
        .text-center { text-align: center; }
        .bg-light { background-color: #fafafa; }
    </style>
</head>
<body>
    <div class="header">
        <h2>DAFTAR JADWAL PERKULIAHAN</h2>
        <p>POLITEKNIK NEGERI JEMBER</p>
        <i style="font-size: 12px;">Laporan Data Distribusi Ruang dan Waktu Kuliah</i>
    </div>

    <table>
        <thead>
            <tr>
                <th width="30px">No</th>
                <th>Hari</th>
                <th>Mata Kuliah</th>
                <th>Dosen Pengampu</th>
                <th>Ruang</th>
                <th>Golongan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data_jadwal as $index => $j)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center"><b>{{ $j->hari }}</b></td>
                <td>{{ $j->matakuliah->Nama_mk }}</td>
                <td>
                    @if($j->matakuliah->pengampu->isNotEmpty())
                        {{ $j->matakuliah->pengampu->first()->dosen->Nama }}
                    @else
                        <span style="color: red;">Belum ditentukan</span>
                    @endif
                </td>
                <td class="text-center">{{ $j->ruang->nama_ruang }}</td>
                <td class="text-center">{{ $j->golongan->nama_Gol }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 30px; text-align: right;">
        <p style="font-size: 12px;">Jember, {{ date('d F Y') }}</p>
        <br><br><br>
        <p><b>Bagian Akademik</b></p>
    </div>
</body>
</html>