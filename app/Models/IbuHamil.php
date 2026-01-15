<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IbuHamil extends Model
{
    protected $fillable = [
    'nama',
    'nik',
    'kategori',
    'bulan_kandungan',
    'pas_foto',
    'umur',
    'alamat',
    'rt',
    'rw',
    'latitude',
    'longitude',
    'riwayat_kematian',
];


    public function histories()
    {
        return $this->hasMany(History::class);
    }
}