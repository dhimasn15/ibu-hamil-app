<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Ibu Hamil & Menyusui</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; }
        .date { font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">DATA IBU HAMIL & MENYUSUI</div>
        <div class="date">Dicetak pada: {{ date('d/m/Y H:i') }}</div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIK</th>
                <th>Umur</th>
                <th>Kategori</th>
                <th>Bulan Kandungan</th>
                <th>Alamat</th>
                <th>RT/RW</th>
                <th>Riwayat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ibuHamils as $key => $ibu)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $ibu->nama }}</td>
                <td>{{ $ibu->nik }}</td>
                <td>{{ $ibu->umur }} tahun</td>
                <td>{{ $ibu->kategori == 'ibu_hamil' ? 'Ibu Hamil' : 'Menyusui' }}</td>
                <td>{{ $ibu->kategori == 'ibu_hamil' ? ($ibu->bulan_kandungan ?? '-') . ' bln' : '-' }}</td>
                <td>{{ $ibu->alamat }}</td>
                <td>RT{{ str_pad($ibu->rt, 2, '0', STR_PAD_LEFT) }}/RW{{ str_pad($ibu->rw, 2, '0', STR_PAD_LEFT) }}</td>
                <td>
                    @switch($ibu->riwayat_kematian)
                        @case('keguguran') Keguguran @break
                        @case('bayi_meninggal_3bulan') Bayi < 3 Bulan @break
                        @case('bayi_meninggal_1tahun') Bayi < 1 Tahun @break
                        @default Tidak Ada
                    @endswitch
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>