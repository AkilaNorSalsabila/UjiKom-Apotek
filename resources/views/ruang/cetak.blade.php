<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Ruang - Politeknik Negeri Jember</title>
    <style>
        body { 
            font-family: 'Helvetica', Arial, sans-serif; 
            line-height: 1.2; 
            margin: 20px;
        }
        /* Kop Surat Formal */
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
        .header span {
            font-size: 12px;
            font-weight: normal;
            font-style: italic;
            display: block;
            margin-top: 5px;
        }
        
        /* Table Styling */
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
        }
        .text-center { 
            text-align: center; 
        }
        
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>DAFTAR RUANG KULIAH</h2>
        <p>KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI</p>
        <p>POLITEKNIK NEGERI JEMBER</p>
        <span>Laporan Master Data Ruang Kuliah</span>
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%">No</th>
                <th width="30%">ID Ruang</th>
                <th>Nama Ruang Kuliah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data_ruang as $index => $r)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $r->id_ruang }}</td>
                <td>{{ $r->nama_ruang }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d/m/Y H:i:s') }}
    </div>
</body>
</html>