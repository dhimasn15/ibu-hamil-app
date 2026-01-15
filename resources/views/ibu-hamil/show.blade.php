@extends('layouts.sidebar')

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
    <div>
        <h1 class="h2 mb-0">Detail Data Ibu</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 mt-2">
                <li class="breadcrumb-item">
                    <a href="{{ route('ibu-hamil.index') }}" class="text-decoration-none">Data Ibu</a>
                </li>
                <li class="breadcrumb-item active">Detail</li>
            </ol>
        </nav>
    </div>
    <div>
        <a href="{{ route('ibu-hamil.edit', $ibuHamil->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-1"></i>Edit Data
        </a>
        <a href="{{ route('ibu-hamil.index') }}" class="btn btn-secondary ms-2">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<!-- Detail Card -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row">
                    
                    <!-- Foto & QR -->
                    <div class="col-md-3 text-center mb-4 mb-md-0">
                        <div class="detail-photo-container mb-3">
                            @if($ibuHamil->pas_foto)
                                <img src="{{ asset('images/'.$ibuHamil->pas_foto) }}" 
                                     alt="{{ $ibuHamil->nama }}" 
                                     class="detail-photo">
                            @else
                                <div class="no-photo">
                                    <i class="bi bi-person-circle"></i>
                                </div>
                            @endif
                        </div>
                        <div class="qr-container mt-3">
                            <img src="{{ asset('qr/ibu-' . $ibuHamil->id . '.png') }}" 
                                 alt="QR Code Ibu {{ $ibuHamil->nama }}">
                        </div>
                    </div>

                    <!-- Detail -->
                    <div class="col-md-9">
                        <div class="row g-3">
                            
                            <!-- Informasi Pribadi -->
                            <div class="col-12">
                                <h5 class="border-bottom pb-2 mb-3">Informasi Pribadi</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="fw-bold mb-1">Nama Lengkap</label>
                                        <p class="mb-0">{{ $ibuHamil->nama ?? '-' }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="fw-bold mb-1">Umur</label>
                                        <p class="mb-0">{{ $ibuHamil->umur ? $ibuHamil->umur . ' tahun' : '-' }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="fw-bold mb-1">Alamat</label>
                                        <p class="mb-0">{{ $ibuHamil->alamat ?? '-' }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="fw-bold mb-1">RT / RW</label>
                                        <p class="mb-0">
                                            RT {{ str_pad($ibuHamil->rt ?? '-', 2, '0', STR_PAD_LEFT) }} / 
                                            RW {{ str_pad($ibuHamil->rw ?? '-', 2, '0', STR_PAD_LEFT) }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Informasi Medis -->
                            <div class="col-12">
                                <h5 class="border-bottom pb-2 mb-3">Informasi Medis</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="fw-bold mb-1">Kategori</label>
                                        <p class="mb-0">
                                            @if($ibuHamil->kategori == 'ibu_hamil')
                                                Ibu Hamil
                                            @elseif($ibuHamil->kategori == 'menyusui')
                                                Menyusui
                                            @else
                                                -
                                            @endif
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="fw-bold mb-1">Riwayat Kematian Bayi</label>
                                        <p class="mb-0">
                                            @switch($ibuHamil->riwayat_kematian)
                                                @case('keguguran')
                                                    Keguguran
                                                    @break
                                                @case('bayi_meninggal_3bulan')
                                                    Bayi Meninggal &lt; 3 Bulan
                                                    @break
                                                @case('bayi_meninggal_1tahun')
                                                    Bayi Meninggal &lt; 1 Tahun
                                                    @break
                                                @default
                                                    Tidak Ada
                                            @endswitch
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="fw-bold mb-1">Bulan Kandungan</label>
                                        <p class="mb-0">
                                            {{ $ibuHamil->kategori == 'ibu_hamil' ? ($ibuHamil->bulan_kandungan ?? '-') . ' Bulan' : '-' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Lokasi -->
                            <div class="col-12">
                                <h5 class="border-bottom pb-2 mb-3">Lokasi</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="fw-bold mb-1">Titik Koordinat</label>
                                        <p class="mb-0">
                                            <i class="bi bi-geo-alt me-1"></i>
                                            {{ $ibuHamil->latitude ?? '-' }}, {{ $ibuHamil->longitude ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Waktu Input -->
                            <div class="col-12">
                                <h5 class="border-bottom pb-2 mb-3">Waktu Mengisi Data</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="fw-bold mb-1">Data Dimasukkan Pada</label>
                                        <p class="mb-0">
                                            {{ \Carbon\Carbon::parse($ibuHamil->created_at)->isoFormat('dddd, D MMMM Y HH:mm') }} WIB
                                        </p>
                                        <small class="text-muted">
                                            ({{ \Carbon\Carbon::parse($ibuHamil->created_at)->diffForHumans() }})
                                        </small>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div> <!-- end col-md-9 -->

                </div> <!-- end row -->
            </div> <!-- end card-body -->
        </div> <!-- end card -->
    </div>
</div>

<!-- Styles -->
<style>
.detail-photo-container {
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Foto Ibu - lingkaran */
.detail-photo {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #fff;
    box-shadow: 0 2px 10px rgba(67, 94, 190, 0.1);
}

/* QR Code - kotak */
.qr-container img {
    width: 200px;
    height: 200px;
    object-fit: contain;
    border: 2px solid #ddd;
    border-radius: 8px;
    background: #fff;
    padding: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

@media (max-width: 768px) {
    .detail-photo,
    .qr-container img {
        width: 150px;
        height: 150px;
    }
}

.no-photo {
    width: 200px;
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(67, 94, 190, 0.05);
    border-radius: 50%;
}

.no-photo i {
    font-size: 4rem;
    opacity: 0.3;
}
</style>
@endsection
