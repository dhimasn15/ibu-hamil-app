@extends('layouts.sidebar')

@section('content')
<div class="container-fluid px-4">
    <!-- Header dengan Breadcrumb dan Tombol Aksi -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Dashboard Ibu Hamil & Menyusui</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('ibu-hamil.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Tambah Data
            </a>
        </div>
    </div>

    <!-- Statistik Utama -->
    <div class="row g-4 mb-4">
        <!-- Total Ibu -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-primary border-4 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 bg-primary bg-opacity-10 p-3 rounded-3">
                            <i class="bi bi-people-fill text-primary fs-4"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">Total Ibu</h6>
                            <h3 class="mb-0">{{ $totalIbu }}</h3>
                            <small class="text-muted">Total data terdaftar</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rata-rata Umur -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-success border-4 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 bg-success bg-opacity-10 p-3 rounded-3">
                            <i class="bi bi-calendar2-heart-fill text-success fs-4"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">Rata-rata Umur</h6>
                            <h3 class="mb-0">{{ number_format($avgUmur, 1) }} <small class="fs-6">Tahun</small></h3>
                            <small class="text-muted">Usia rata-rata</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dengan Riwayat -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-warning border-4 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 bg-warning bg-opacity-10 p-3 rounded-3">
                            <i class="bi bi-clipboard2-pulse-fill text-warning fs-4"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">Dengan Riwayat</h6>
                            <h3 class="mb-0">{{ $totalDenganRiwayat }}</h3>
                            <small class="text-muted">Kasus khusus</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Bulan Ini -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-info border-4 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 bg-info bg-opacity-10 p-3 rounded-3">
                            <i class="bi bi-graph-up-arrow text-info fs-4"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">Data Bulan Ini</h6>
                            <h3 class="mb-0">{{ $dataBulanIni }}</h3>
                            <small class="text-muted">Penambahan terakhir</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Utama -->
    <div class="row g-4 mb-4">
        <!-- Distribusi RT/RW -->
        <div class="col-12">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-geo-alt-fill text-primary me-2"></i>Distribusi per RT/RW
                        </h5>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="rtRwChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Pendukung -->
    <div class="row g-4">
        <!-- Distribusi Umur -->
        <div class="col-xl-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-people-fill text-success me-2"></i>Distribusi Umur
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="umurChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- Riwayat Kematian -->
        <div class="col-xl-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-clipboard2-pulse-fill text-warning me-2"></i>Riwayat Kematian
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="riwayatChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- Trend Bulanan -->
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-graph-up-arrow text-info me-2"></i>Trend Data Bulanan
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="trendChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
<script>
    // Data dari controller
    const umurData = @json($umurData);
    const riwayatData = @json($riwayatData);
    const trendData = @json($trendData);
    const rtRwData = @json($rtRwData);

    // Warna konsisten
    const colors = {
        primary: '#4e73df',
        success: '#1cc88a',
        info: '#36b9cc',
        warning: '#f6c23e',
        danger: '#e74a3b',
        secondary: '#858796',
        dark: '#5a5c69'
    };

    // Grafik Distribusi RT/RW
    new Chart(document.getElementById('rtRwChart'), {
        type: 'bar',
        data: {
            labels: rtRwData.labels,
            datasets: [{
                label: 'Jumlah Ibu',
                data: rtRwData.data,
                backgroundColor: colors.primary,
                borderColor: colors.primary,
                borderWidth: 1,
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: colors.dark,
                    titleFont: { size: 14 },
                    bodyFont: { size: 12 },
                    padding: 12,
                    cornerRadius: 4,
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        display: true,
                        drawBorder: false
                    },
                    ticks: {
                        stepSize: 1
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Grafik Distribusi Umur
    new Chart(document.getElementById('umurChart'), {
        type: 'bar',
        data: {
            labels: umurData.labels,
            datasets: [{
                label: 'Jumlah Ibu',
                data: umurData.data,
                backgroundColor: colors.success,
                borderColor: colors.success,
                borderWidth: 1,
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: colors.dark,
                    titleFont: { size: 14 },
                    bodyFont: { size: 12 },
                    padding: 12,
                    cornerRadius: 4,
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        display: true,
                        drawBorder: false
                    },
                    ticks: {
                        stepSize: 1
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Grafik Riwayat Kematian
    new Chart(document.getElementById('riwayatChart'), {
        type: 'doughnut',
        data: {
            labels: riwayatData.labels,
            datasets: [{
                data: riwayatData.data,
                backgroundColor: [
                    colors.success,
                    colors.danger,
                    colors.warning,
                    colors.info
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    backgroundColor: colors.dark,
                    titleFont: { size: 14 },
                    bodyFont: { size: 12 },
                    padding: 12,
                    cornerRadius: 4
                },
                datalabels: {
                    formatter: (value, ctx) => {
                        let sum = ctx.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
                        let percentage = (value * 100 / sum).toFixed(1) + '%';
                        return percentage;
                    },
                    color: '#fff',
                    font: {
                        weight: 'bold',
                        size: 12
                    }
                }
            }
        },
        plugins: [ChartDataLabels]
    });

    // Grafik Trend Bulanan
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: trendData.labels,
            datasets: [{
                label: 'Jumlah Data',
                data: trendData.data,
                fill: false,
                backgroundColor: colors.info,
                borderColor: colors.info,
                tension: 0.3,
                pointBackgroundColor: colors.info,
                pointBorderColor: '#fff',
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: colors.dark,
                    titleFont: { size: 14 },
                    bodyFont: { size: 12 },
                    padding: 12,
                    cornerRadius: 4,
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        display: true,
                        drawBorder: false
                    },
                    ticks: {
                        stepSize: 1
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
@endpush

@push('styles')
<style>
    /* Custom CSS untuk dashboard */
    .card {
        border-radius: 0.5rem;
        transition: all 0.3s ease;
    }
    
    .card:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }
    
    .card-header {
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .breadcrumb {
        padding: 0.5rem 1rem;
        background-color: transparent;
        border-radius: 0.25rem;
    }
    
    .breadcrumb-item.active {
        color: #6c757d;
    }
    
    h1, h2, h3, h4, h5, h6 {
        font-weight: 600;
    }
    
    .text-muted {
        color: #6c757d !important;
    }
    
    /* Animasi untuk statistik */
    .stat-card {
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card-body {
            padding: 1rem;
        }
        
        .card-header h5 {
            font-size: 1rem;
        }
    }
</style>
@endpush