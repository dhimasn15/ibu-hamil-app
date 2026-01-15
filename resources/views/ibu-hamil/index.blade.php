@extends('layouts.sidebar')

@section('content')

<div class="container py-4">
    <h2 class="mb-3">Peta Desa Cisarua - Kecamatan Tegalwaru</h2>
    <div id="map" style="height: 300px; border-radius: 8px; border: 1px solid #ddd;"></div>
</div>

<!-- Page Header -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
    <div>
        <h1 class="h2 mb-0">Data Ibu Hamil & Menyusui</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 mt-2">
                <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active">Data Ibu</li>
            </ol>
        </nav>
    </div>
    <div class="mt-3 mt-md-0">
        <a href="{{ route('ibu-hamil.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Tambah Data
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4 g-3">
    <!-- Total Data -->
    <div class="col-12 col-sm-6 col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="p-2 rounded-3 bg-primary bg-opacity-10">
                            <i class="bi bi-people fs-4 text-primary"></i>
                        </div>
                    </div>
                    <div>
                        <div class="fs-6 text-muted">Total Data</div>
                        <div class="h3 mb-0">
                            {{ $ibuHamils instanceof \Illuminate\Pagination\LengthAwarePaginator ? $ibuHamils->total() : $ibuHamils->count() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Ibu Hamil -->
    <div class="col-12 col-sm-6 col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="p-2 rounded-3 bg-success bg-opacity-10">
                            <i class="bi bi-person-fill fs-4 text-success"></i>
                        </div>
                    </div>
                    <div>
                        <div class="fs-6 text-muted">Ibu Hamil</div>
                        <div class="h3 mb-0">{{ $ibuHamilsAll->where('kategori', 'ibu_hamil')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Ibu Menyusui -->
    <div class="col-12 col-sm-6 col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="p-2 rounded-3 bg-info bg-opacity-10">
                            <i class="bi bi-person-bounding-box fs-4 text-info"></i>
                        </div>
                    </div>
                    <div>
                        <div class="fs-6 text-muted">Ibu Menyusui</div>
                        <div class="h3 mb-0">{{ $ibuHamilsAll->where('kategori', 'menyusui')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
    <i class="bi bi-check-circle me-1"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- Compact Search & Filter Section -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-2 px-3 border-bottom">
        <h6 class="mb-0 fw-semibold text-primary">
            <i class="bi bi-funnel me-1"></i> Filter Data Ibu Hamil
        </h6>
    </div>
    <div class="card-body p-3">
    <form action="{{ route('ibu-hamil.search') }}" method="GET" class="row gy-3 gx-3 align-items-end">
        {{-- Nama --}}
        <div class="col-12 col-sm-6 col-md-3">
            <label class="form-label small mb-1">Nama</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="bi bi-person text-muted small"></i></span>
                <input 
                    type="text" 
                    name="nama" 
                    class="form-control" 
                    placeholder="Cari nama..."
                    value="{{ request('nama') }}"
                >
            </div>
        </div>

        {{-- Umur --}}
        <div class="col-6 col-sm-3 col-md-2">
            <label class="form-label small mb-1">Umur</label>
            <input 
                type="number" 
                name="umur" 
                class="form-control form-control-sm" 
                placeholder="15-50"
                value="{{ request('umur') }}"
                min="15" max="50"
            >
        </div>

        {{-- Kategori --}}
        <div class="col-6 col-sm-3 col-md-2">
            <label class="form-label small mb-1">Kategori</label>
            <select name="kategori" id="kategoriSelect" class="form-select form-select-sm">
                <option value="">Semua</option>
                <option value="ibu_hamil" {{ request('kategori') == 'ibu_hamil' ? 'selected' : '' }}>Ibu Hamil</option>
                <option value="menyusui" {{ request('kategori') == 'menyusui' ? 'selected' : '' }}>Menyusui</option>
            </select>
        </div>

        {{-- Usia Kandungan --}}
        <div id="usiaKandunganFields" class="col-6 col-sm-3 col-md-2 d-none">
            <label class="form-label small mb-1">Usia Kandungan</label>
            <select name="rentang_kandungan" class="form-select form-select-sm">
                <option value="">Semua</option>
                <option value="1-5" {{ request('rentang_kandungan') == '1-5' ? 'selected' : '' }}>1-5 Bulan</option>
                <option value="5-10" {{ request('rentang_kandungan') == '5-10' ? 'selected' : '' }}>5-10 Bulan</option>
            </select>
        </div>

        {{-- Riwayat --}}
        <div class="col-6 col-sm-3 col-md-2">
            <label class="form-label small mb-1">Riwayat Kematian Bayi</label>
            <select name="riwayat_kematian" class="form-select form-select-sm">
                <option value="">Semua</option>
                <option value="tidak_ada" {{ request('riwayat_kematian') == 'tidak_ada' ? 'selected' : '' }}>Tidak Ada</option>
                <option value="keguguran" {{ request('riwayat_kematian') == 'keguguran' ? 'selected' : '' }}>Keguguran</option>
                <option value="bayi_meninggal_3bulan" {{ request('riwayat_kematian') == 'bayi_meninggal_3bulan' ? 'selected' : '' }}>Bayi &lt;3 Bulan</option>
                <option value="bayi_meninggal_1tahun" {{ request('riwayat_kematian') == 'bayi_meninggal_1tahun' ? 'selected' : '' }}>Bayi &lt;1 Tahun</option>
            </select>
        </div>

        {{-- RT --}}
        <div class="col-6 col-sm-2 col-md-1">
            <label class="form-label small mb-1">RT</label>
            <select name="rt" class="form-select form-select-sm">
                <option value="">Semua</option>
                <option value="001" {{ request('rt') == '001' ? 'selected' : '' }}>001</option>
                <option value="002" {{ request('rt') == '002' ? 'selected' : '' }}>002</option>
            </select>
        </div>

        {{-- RW --}}
        <div class="col-6 col-sm-2 col-md-1">
            <label class="form-label small mb-1">RW</label>
            <select name="rw" class="form-select form-select-sm">
                <option value="">Semua</option>
                <option value="001" {{ request('rw') == '001' ? 'selected' : '' }}>001</option>
                <option value="002" {{ request('rw') == '002' ? 'selected' : '' }}>002</option>
            </select>
        </div>

        {{-- Tombol Filter & Reset --}}
        <div class="col-12 col-md-2">
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" class="btn btn-primary btn-sm w-100 w-md-auto">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                <a href="{{ route('ibu-hamil.index') }}" class="btn btn-outline-secondary btn-sm w-100 w-md-auto">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </a>
            </div>
        </div>
    </form>
</div>

</div>

<!-- Data Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 border-bottom">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="mb-0 fw-semibold">Daftar Ibu Hamil & Menyusui</h5>
            </div>
            <div class="col-auto">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-gear me-1"></i> Aksi
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('ibu-hamil.exportPDF') }}" target="_blank">
                                <i class="bi bi-download me-2"></i>Export PDF
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#" onclick="window.print(); return false;">
                                <i class="bi bi-printer me-2"></i>Print
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="min-width: 100%;">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 50px;">Foto</th>
                        <th>Nama</th>
                        <th style="width: 70px;">Umur</th>
                        <th style="width: 90px;">Kategori</th>
                        <th style="width: 90px;">Kandungan</th>
                        <th style="width: 120px;">Riwayat</th>
                        <th style="min-width: 150px;">Alamat</th>
                        <th style="width: 80px;">RT/RW</th>
                        <th style="width: 120px;" class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ibuHamils as $ibu)
                    <tr>
                        <td class="ps-3">
                            @if($ibu->pas_foto)
                            <img src="{{ asset('images/'.$ibu->pas_foto) }}" class="rounded-circle" width="40" height="40" alt="{{ $ibu->nama }}" style="object-fit: cover;">
                            @else
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="bi bi-person text-muted"></i>
                            </div>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-column">
                                <span class="fw-medium text-dark">{{ $ibu->nama }}</span>
                                <small class="text-muted">{{ $ibu->nik }}</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark">{{ $ibu->umur }} thn</span>
                        </td>
                        <td>
                            @if($ibu->kategori == 'ibu_hamil')
                            <span class="badge bg-primary bg-opacity-10 text-primary">Hamil</span>
                            @else
                            <span class="badge bg-success bg-opacity-10 text-success">Menyusui</span>
                            @endif
                        </td>
                        <td>
                            @if($ibu->kategori == 'ibu_hamil')
                            <span class="badge bg-info bg-opacity-10 text-info">
                                {{ $ibu->bulan_kandungan ?? '-' }} bln
                            </span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @switch($ibu->riwayat_kematian)
                                @case('keguguran')
                                    <span class="badge bg-warning bg-opacity-10 text-warning">Keguguran</span>
                                    @break
                                @case('bayi_meninggal_3bulan')
                                    <span class="badge bg-danger bg-opacity-10 text-danger">Bayi < 3 Bulan</span>
                                    @break
                                @case('bayi_meninggal_1tahun')
                                    <span class="badge bg-danger bg-opacity-10 text-danger">Bayi < 1 Tahun</span>
                                    @break
                                @default    
                                    <span class="badge bg-success bg-opacity-10 text-success">Tidak Ada</span>
                            @endswitch
                        </td>
                        <td>
                            <div class="text-truncate" style="max-width: 200px;" data-bs-toggle="tooltip" title="{{ $ibu->alamat }}">
                                {{ $ibu->alamat }}
                            </div>
                        </td>
                        <td>
                            <span class="text-muted">
                                RT{{ str_pad($ibu->rt, 2, '0', STR_PAD_LEFT) }}/RW{{ str_pad($ibu->rw, 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>
                        <td class="text-end pe-3">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#locationModal" 
                                    data-lat="{{ $ibu->latitude }}" 
                                    data-lng="{{ $ibu->longitude }}" 
                                    data-name="{{ $ibu->nama }}"
                                    data-umur="{{ $ibu->umur }}"
                                    data-kategori="{{ $ibu->kategori == 'ibu_hamil' ? 'Ibu Hamil' : 'Menyusui' }}"
                                    data-kandungan="{{ $ibu->bulan_kandungan ?? '-' }}"
                                    data-riwayat="{{ $ibu->riwayat_kematian }}"
                                    data-alamat="{{ $ibu->alamat }}"
                                    data-rt="{{ str_pad($ibu->rt, 2, '0', STR_PAD_LEFT) }}"
                                    data-rw="{{ str_pad($ibu->rw, 2, '0', STR_PAD_LEFT) }}">
                                    <i class="bi bi-geo-alt"></i>
                                </button>
                                <a href="{{ route('ibu-hamil.show', $ibu->id) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('ibu-hamil.edit', $ibu->id) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox display-6 d-block mb-2"></i>
                            Tidak ada data yang ditemukan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <!-- Pagination Section -->
    @if($ibuHamils instanceof \Illuminate\Pagination\LengthAwarePaginator)
    <div class="card-footer bg-white border-top py-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <small class="text-muted">Menampilkan {{ $ibuHamils->firstItem() ?? 0 }} sampai {{ $ibuHamils->lastItem() ?? 0 }} dari {{ $ibuHamils->total() ?? 0 }} data</small>
            </div>
            <div class="col-md-6">
                <nav aria-label="Page navigation" class="float-md-end">
                    <ul class="pagination pagination-sm mb-0">
                        {{ $ibuHamils->onEachSide(1)->links('pagination::bootstrap-4') }}
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Location Modal -->
<div class="modal fade" id="locationModal" tabindex="-1" aria-labelledby="locationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="locationModalLabel">Lokasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0" style="height: 400px;">
                <div id="modalMap" style="height: 100%; width: 100%; border-radius: 0 0 .3rem .3rem;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .table thead {
            display: none;
        }
        
        .table tbody tr {
            display: block;
            margin-bottom: 1rem;
            border: 1px solid #dee2e6;
            border-radius: 0.25rem;
        }
        
        .table td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 1rem;
            border: none;
            border-bottom: 1px solid #dee2e6;
        }
        
        .table td:before {
            content: attr(data-label);
            font-weight: 600;
            color: #495057;
            margin-right: 1rem;
            flex: 1;
        }
        
        .table td[data-label="Foto"],
        .table td[data-label="Aksi"] {
            justify-content: center;
        }
        
        .table td[data-label="Foto"]:before,
        .table td[data-label="Aksi"]:before {
            display: none;
        }
        
        .btn-group .btn {
            margin: 0 2px;
        }
    }
    
    /* Print styles */
    @media print {
        .btn, .breadcrumb, .card-header, nav, .dropdown, .filter-section {
            display: none !important;
        }
        .table {
            font-size: 10px;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }
    
    /* Form controls for small screens */
    .form-control-xs,
    .form-select-xs {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
        line-height: 1.5;
    }
    
    .btn-xs {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
        line-height: 1.5;
        height: calc(1.5em + 0.5rem + 2px);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize main map
    var map = L.map('map').setView([-6.6109334, 107.3319797], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Add markers for all ibuHamils
    @foreach($ibuHamilsAll as $ibu)
        @if($ibu->latitude && $ibu->longitude)
            L.marker([{{ $ibu->latitude }}, {{ $ibu->longitude }}]).addTo(map)
                .bindPopup(
                    '<strong>{{ $ibu->nama }}</strong><br>' +
                    'Umur: {{ $ibu->umur }}<br>' +
                    'Kategori: {{ $ibu->kategori == "ibu_hamil" ? "Ibu Hamil" : "Menyusui" }}'
                );
        @endif
    @endforeach

    // Initialize modal map
    var modalMap;
    var marker;
    
    // Event when location modal is shown
    document.getElementById('locationModal').addEventListener('shown.bs.modal', function (event) {
        var button = event.relatedTarget;
        var lat = parseFloat(button.getAttribute('data-lat'));
        var lng = parseFloat(button.getAttribute('data-lng'));
        var name = button.getAttribute('data-name');
        
        // Update modal title
        document.getElementById('locationModalLabel').textContent = 'Lokasi ' + name;
        
        // Initialize map if not already done
        if (!modalMap) {
            modalMap = L.map('modalMap').setView([lat, lng], 16);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(modalMap);
        } else {
            modalMap.setView([lat, lng], 16);
        }
        
        // Remove old marker if exists
        if (marker) {
            modalMap.removeLayer(marker);
        }
        
        // Add new marker with popup
        marker = L.marker([lat, lng]).addTo(modalMap)
            .bindPopup(`
                <div style="font-size: 14px;">
                    <strong>Nama:</strong> ${name}<br>
                    <strong>Umur:</strong> ${button.getAttribute('data-umur')} tahun<br>
                    <strong>Kategori:</strong> ${button.getAttribute('data-kategori')}<br>
                    <strong>Kandungan:</strong> ${button.getAttribute('data-kandungan')} minggu<br>
                    <strong>Riwayat:</strong> ${button.getAttribute('data-riwayat')}<br>
                    <strong>Alamat:</strong> ${button.getAttribute('data-alamat')}<br>
                    <strong>RT/RW:</strong> ${button.getAttribute('data-rt')}/${button.getAttribute('data-rw')}
                </div>
            `)
            .openPopup();
    });

    // Clean up when modal is hidden
    document.getElementById('locationModal').addEventListener('hidden.bs.modal', function () {
        if (modalMap) {
            modalMap.remove();
            modalMap = null;
            marker = null;
        }
    });

    // Toggle usia kandungan fields based on kategori selection
    const kategoriSelect = document.getElementById('kategoriSelect');
    const usiaKandunganFields = document.getElementById('usiaKandunganFields');

    function toggleUsiaKandunganFields() {
        if (kategoriSelect.value === 'ibu_hamil') {
            usiaKandunganFields.classList.remove('d-none');
        } else {
            usiaKandunganFields.classList.add('d-none');
        }
    }

    kategoriSelect.addEventListener('change', toggleUsiaKandunganFields);
    toggleUsiaKandunganFields();

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

@endsection