<!DOCTYPE html>
<html>
<head>
    <title>Laporan KRS - Politeknik Negeri Jember</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; margin: 20px; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; font-size: 11px; }
        th { background-color: #f2f2f2; text-transform: uppercase; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>DAFTAR KARTU RENCANA STUDI (KRS)</h2>
        <p>POLITEKNIK NEGERI JEMBER</p>
        <i style="font-size: 12px;">Laporan Data Pengambilan Mata Kuliah</i>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama Mahasiswa</th>
                <th>Kode MK</th>
                <th>Nama Mata Kuliah</th>
                <th>SKS</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data_krs as $index => $k)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $k->NIM }}</td>
                <td>{{ $k->mahasiswa->Nama }}</td>
                <td class="text-center">{{ $k->Kode_mk }}</td>
                <td>{{ $k->matakuliah->Nama_mk }}</td>
                <td class="text-center">{{ $k->matakuliah->sks }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>