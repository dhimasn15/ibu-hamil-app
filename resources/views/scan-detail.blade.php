<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Ibu Hamil - Sistem Pendataan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a86ff;
            --light-primary: rgba(67, 97, 238, 0.1);
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        .detail-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .breadcrumb {
            background-color: transparent;
            padding: 0.5rem 0;
        }
        
        .detail-card {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: none;
        }
        
        .detail-photo-container {
            position: relative;
            margin: 0 auto;
            width: fit-content;
        }
        
        .detail-photo {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .no-photo {
            width: 200px;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--light-primary);
            border-radius: 50%;
            border: 4px solid white;
        }
        
        .no-photo i {
            font-size: 4rem;
            color: var(--primary-color);
            opacity: 0.5;
        }
        
        .qr-container {
            margin-top: 1.5rem;
            padding: 10px;
            background-color: white;
            border-radius: 8px;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .qr-container img {
            width: 180px;
            height: 180px;
            object-fit: contain;
        }
        
        .info-section {
            margin-bottom: 1.5rem;
        }
        
        .info-section h5 {
            position: relative;
            padding-bottom: 0.5rem;
            color: var(--primary-color);
        }
        
        .info-section h5::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 3px;
        }
        
        .info-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.25rem;
        }
        
        .info-value {
            color: #212529;
            margin-bottom: 1rem;
        }
        
        .btn-edit {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #212529;
        }
        
        @media (max-width: 768px) {
            .detail-photo,
            .no-photo {
                width: 150px;
                height: 150px;
            }
            
            .qr-container img {
                width: 140px;
                height: 140px;
            }
            
            .text-center-mobile {
                text-align: center !important;
            }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <!-- Header Section -->
        <div class="text-center mb-4">
            <h1 class="detail-header fw-bold mb-3">Detail Ibu Hamil</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </nav>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-center mb-4 gap-2">
        
            <a href="{{ route('welcome') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <!-- Detail Card -->
        <div class="card detail-card">
            <div class="card-body p-4">
                <div class="row align-items-center g-4">
                    <!-- Photo & QR Column -->
                    <div class="col-md-4 text-center">
                        <div class="detail-photo-container mb-3">
                            @if($ibuHamil->pas_foto)
                                <img src="{{ asset('images/'.$ibuHamil->pas_foto) }}" 
                                     alt="Foto {{ $ibuHamil->nama }}" 
                                     class="detail-photo">
                            @else
                                <div class="no-photo">
                                    <i class="bi bi-person-bounding-box"></i>
                                </div>
                            @endif
                        </div>
                        <div class="qr-container">
                            <img src="{{ asset('qr/ibu-' . $ibuHamil->id . '.png') }}" 
                                 alt="QR Code Ibu {{ $ibuHamil->nama }}">
                        </div>
                    </div>

                    <!-- Information Column -->
                    <div class="col-md-8">
                        <!-- Personal Information -->
                        <div class="info-section">
                            <h5 class="mb-3">
                                <i class="bi bi-person-vcard me-2"></i>Informasi Pribadi
                            </h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <p class="info-label">Nama Lengkap</p>
                                    <p class="info-value">{{ $ibuHamil->nama ?? '-' }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="info-label">Umur</p>
                                    <p class="info-value">
                                        {{ $ibuHamil->umur ? $ibuHamil->umur . ' tahun' : '-' }}
                                    </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="info-label">Alamat</p>
                                    <p class="info-value">{{ $ibuHamil->alamat ?? '-' }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="info-label">RT / RW</p>
                                    <p class="info-value">
                                        RT {{ str_pad($ibuHamil->rt ?? '-', 2, '0', STR_PAD_LEFT) }} / 
                                        RW {{ str_pad($ibuHamil->rw ?? '-', 2, '0', STR_PAD_LEFT) }}
                                    </p>
                                </div>
                               
                            </div>
                        </div>

                        <!-- Medical Information -->
                        <div class="info-section">
                            <h5 class="mb-3">
                                <i class="bi bi-heart-pulse me-2"></i>Informasi Medis
                            </h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <p class="info-label">Kategori</p>
                                    <p class="info-value">
                                        @if($ibuHamil->kategori == 'ibu_hamil')
                                            Ibu Hamil
                                        @elseif($ibuHamil->kategori == 'menyusui')
                                            Menyusui
                                        @else
                                            -
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="info-label">Riwayat Kematian Bayi</p>
                                    <p class="info-value">
                                        @switch($ibuHamil->riwayat_kematian)
                                            @case('keguguran')
                                                Keguguran
                                                @break
                                            @case('bayi_meninggal_3bulan')
                                                Bayi Meninggal < 3 Bulan
                                                @break
                                            @case('bayi_meninggal_1tahun')
                                                Bayi Meninggal < 1 Tahun
                                                @break
                                            @default
                                                Tidak Ada
                                        @endswitch
                                    </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="info-label">Bulan Kandungan</p>
                                    <p class="info-value">
                                        {{ $ibuHamil->kategori == 'ibu_hamil' ? ($ibuHamil->bulan_kandungan ?? '-') . ' Bulan' : '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Location Information -->
                        <div class="info-section">
                            <h5 class="mb-3">
                                <i class="bi bi-geo-alt me-2"></i>Lokasi
                            </h5>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <p class="info-label">Titik Koordinat</p>
                                    <p class="info-value">
                                        {{ $ibuHamil->latitude ?? '-' }}, {{ $ibuHamil->longitude ?? '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Timestamp Information -->
                        <div class="info-section">
                            <h5 class="mb-3">
                                <i class="bi bi-clock-history me-2"></i>Waktu Pendataan
                            </h5>
                            <div class="row">
                                <div class="col-12">
                                    <p class="info-label">Data Dimasukkan Pada</p>
                                    <p class="info-value">
                                        {{ \Carbon\Carbon::parse($ibuHamil->created_at)->isoFormat('dddd, D MMMM Y HH:mm') }} WIB
                                        <br>
                                        <small class="text-muted">
                                            ({{ \Carbon\Carbon::parse($ibuHamil->created_at)->diffForHumans() }})
                                        </small>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>