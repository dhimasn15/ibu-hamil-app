<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IbuHamil;
use Revolution\Google\Sheets\Facades\Sheets;

class BackupController extends Controller
{
    public function exportToSheet()
    {
        $data = IbuHamil::all()->map(function ($item) {
    return [
        $item->nama,
        $item->umur,
        $item->kategori,
        $item->usia_kandungan,
        $item->riwayat_kematian,
        $item->alamat,
        $item->rt,
        $item->rw,
    ];
})->toArray();

// Jika ingin menambahkan judul di atas data:
array_unshift($data, [
    'Nama', 'Umur', 'Kategori', 'Usia Kandungan', 'Riwayat Kematian', 'Alamat', 'RT', 'RW'
]);

Sheets::spreadsheet('1Tgz5OfIshyiglAOjLZe_4yDPB_BWfCf88HTAyv5IJUE')
    ->sheet('Sheet1')
    ->append($data);

return response()->json(['message' => 'Data berhasil dikirim ke Google Sheets!']);

    }
}
