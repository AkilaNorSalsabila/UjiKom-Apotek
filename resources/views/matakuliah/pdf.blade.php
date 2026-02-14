<!DOCTYPE html>
<html>
<head>
    <title>Laporan Mata Kuliah - Politeknik Negeri Jember</title>
    <style>
        body { font-family: sans-serif; line-height: 1.2; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px double #000; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; font-size: 14px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid black; padding: 8px; }
        th { background-color: #f2f2f2; text-align: center; font-size: 12px; }
        td { font-size: 11px; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>DAFTAR MATA KULIAH</h2>
        <p>POLITEKNIK NEGERI JEMBER</p>
        <p style="font-size: 12px; font-weight: normal;"><i>Laporan Data Kurikulum Akademik</i></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Kode MK</th>
                <th>Nama Mata Kuliah</th>
                <th width="10%">SKS</th>
                <th width="10%">Smt</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data_mk as $index => $mk)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $mk->Kode_mk }}</td>
                <td>{{ $mk->Nama_mk }}</td>
                <td class="text-center">{{ $mk->sks }}</td>
                <td class="text-center">{{ $mk->semester }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>