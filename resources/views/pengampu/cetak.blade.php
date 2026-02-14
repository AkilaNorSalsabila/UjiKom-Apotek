<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pengampu Mata Kuliah - Politeknik Negeri Jember</title>
    <style>
        body { 
            font-family: 'Helvetica', Arial, sans-serif; 
            line-height: 1.2; 
            margin: 20px;
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
            border-bottom: 3px double #000; 
            padding-bottom: 10px; 
        }
        .header h2 { 
            margin: 0; 
            font-size: 18px; 
            text-transform: uppercase;
        }
        .header p { 
            margin: 5px 0 0; 
            font-size: 14px; 
            font-weight: bold;
        }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
        }
        table, th, td { 
            border: 1px solid black; 
            padding: 8px; 
        }
        th { 
            background-color: #f2f2f2; 
            text-align: center; 
            font-size: 12px;
            text-transform: uppercase;
        }
        td {
            font-size: 11px;
            vertical-align: top;
        }
        .text-center { text-align: center; }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
            font-style: italic;
        }
        ul { margin: 0; padding-left: 15px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>DAFTAR PENGAMPU MATA KULIAH</h2>
        <p>KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI</p>
        <p>POLITEKNIK NEGERI JEMBER</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Kode MK</th>
                <th width="30%">Nama Mata Kuliah</th>
                <th>Dosen Pengampu (Team Teaching)</th>
            </tr>
        </thead>
        <tbody>
            {{-- Menggunakan $loop->iteration untuk No agar tidak error --}}
            @foreach($data_pengampu as $kode_mk => $items)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ $kode_mk }}</td>
                <td>{{ $items->first()->matakuliah->Nama_mk ?? 'N/A' }}</td>
                <td>
                    <ul>
                        @foreach($items as $p)
                            <li>{{ $p->dosen->Nama }} (NIP: {{ $p->NIP }})</li>
                        @endforeach
                    </ul>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d/m/Y H:i:s') }}
    </div>
</body>
</html>