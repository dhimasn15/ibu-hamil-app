@extends('layouts.sidebar')

@section('content')

<!-- Page Header -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
    <div>
        <h1 class="h2 mb-0">Tambah Data Ibu Hamil/Menyusui</h1>
        <nav aria-label="breadcrumb" class="mt-2">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('ibu-hamil.index') }}" class="text-decoration-none">Data Ibu</a>
                </li>
                <li class="breadcrumb-item active">Tambah Data</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Card Form Tambah Data -->
<div class="card-body" style="max-width: 900px; margin: auto;">
    <form method="POST" action="{{ route('ibu-hamil.store') }}" enctype="multipart/form-data" class="row g-2">
        @csrf

        <!-- Nama dan NIK -->
        <div class="col-md-6">
            <label for="nama" class="form-label small">Nama Lengkap</label>
            <input type="text" class="form-control form-control-sm" id="nama" name="nama" required placeholder="Nama lengkap">
        </div>
        <div class="col-md-6">
            <label for="nik" class="form-label small">NIK</label>
            <input type="text" class="form-control form-control-sm" id="nik" name="nik" required placeholder="NIK" inputmode="numeric" maxlength="16">
        </div>

        <!-- Kategori dan Bulan Kandungan -->
        <div class="col-md-6">
            <label for="kategori" class="form-label small">Kategori</label>
            <select name="kategori" id="kategori" class="form-select form-select-sm" required>
                <option value="">-- Pilih --</option>
                <option value="ibu_hamil">Ibu Hamil</option>
                <option value="menyusui">Menyusui</option>
            </select>
        </div>
        <div class="col-md-6 d-none" id="bulan_kandungan_group">
            <label for="bulan_kandungan" class="form-label small">Bulan Kandungan</label>
            <input type="number" class="form-control form-control-sm" id="bulan_kandungan" name="bulan_kandungan" min="1" max="12" maxlength="2" placeholder="Bulan">
        </div>

        <!-- Umur dan Foto -->
        <div class="col-md-6">
            <label for="umur" class="form-label small">Umur Ibu</label>
            <input type="number" class="form-control form-control-sm" id="umur" name="umur" required min="15" max="50" maxlength="2" placeholder="Umur">
        </div>
        <div class="col-md-6">
            <label for="pas_foto" class="form-label small">Pas Foto</label>
            <input type="file" class="form-control form-control-sm" id="pas_foto" name="pas_foto" accept="image/*">
        </div>

        <!-- Alamat -->
        <div class="col-12">
            <label for="alamat" class="form-label small">Alamat Lengkap</label>
            <textarea class="form-control form-control-sm" id="alamat" name="alamat" rows="2" required placeholder="Alamat lengkap"></textarea>
        </div>

        <!-- RT RW -->
<div class="col-md-6">
    <label for="rt" class="form-label small">RT</label>
    <select class="form-select form-select-sm" id="rt" name="rt" required>
        <option value="">-- Pilih RT --</option>
        <option value="001">RT 001</option>
        <option value="002">RT 002</option>
        <option value="003">RT 003</option>
    </select>
</div>
<div class="col-md-6">
    <label for="rw" class="form-label small">RW</label>
    <select class="form-select form-select-sm" id="rw" name="rw" required>
        <option value="">-- Pilih RW --</option>
        <option value="001">RW 001</option>
        <option value="002">RW 002</option>
        <option value="003">RW 003</option>
    </select>
</div>


        <div class="col-12">
    <label for="maps_link" class="form-label small">Link Google Maps</label>
    <input type="url" class="form-control form-control-sm" id="maps_link" placeholder="Tempel link Google Maps di sini">
    <button type="button" id="btn-generate-koordinat" class="btn btn-outline-success btn-sm mt-2">
        <i class="bi bi-geo me-1"></i> Generate Koordinat
    </button>
</div>

        
        <!-- Latitude & Longitude -->
        <div class="col-md-6">
            <label for="latitude" class="form-label small">Latitude</label>
            <input type="number" step="any" class="form-control form-control-sm" id="latitude" name="latitude" required placeholder="Latitude">
        </div>
        <div class="col-md-6">
            <label for="longitude" class="form-label small">Longitude</label>
            <input type="number" step="any" class="form-control form-control-sm" id="longitude" name="longitude" required placeholder="Longitude">
        </div>
        <div class="col-12 text-end">
            <button type="button" id="btn-lokasi" class="btn btn-outline-primary btn-sm mt-1">
                <i class="bi bi-geo-fill me-1"></i> Isi Lokasi Saya
            </button>
        </div>

        <!-- Riwayat Kematian -->
        <div class="col-12">
            <label for="riwayat_kematian" class="form-label small">Riwayat Kematian</label>
            <select name="riwayat_kematian" id="riwayat_kematian" class="form-select form-select-sm" required>
                <option value="tidak_ada">Tidak Ada</option>
                <option value="keguguran">Keguguran</option>
                <option value="bayi_meninggal_3bulan">Bayi Meninggal &lt; 3 Bulan</option>
                <option value="bayi_meninggal_1tahun">Bayi Meninggal &lt; 1 Tahun</option>
            </select>
        </div>

        <!-- Tombol -->
        <div class="col-12 d-flex justify-content-end gap-2 mt-2">
            <a href="{{ route('ibu-hamil.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-x-circle me-1"></i> Batal
            </a>
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="bi bi-save me-1"></i> Simpan Data
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnGenerate = document.getElementById('btn-generate-koordinat');
    const mapsInput = document.getElementById('maps_link');
    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');

    btnGenerate.addEventListener('click', function () {
        const url = mapsInput.value.trim();
        const regex = /@?(-?\d+\.\d+),\s*(-?\d+\.\d+)/; // menangkap pola koordinat

        const match = url.match(regex);
        if (match) {
            latitudeInput.value = parseFloat(match[1]).toFixed(6);
            longitudeInput.value = parseFloat(match[2]).toFixed(6);
            alert('Koordinat berhasil diambil dari link.');
        } else {
            alert('Link tidak valid atau tidak mengandung koordinat.');
        }
    });
});
</script>



<!-- Script Geolocation -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnLokasi = document.getElementById('btn-lokasi');
    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');

    btnLokasi.addEventListener('click', function () {
        if (navigator.geolocation) {
            btnLokasi.disabled = true;
            btnLokasi.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Mengambil lokasi...';

            navigator.geolocation.getCurrentPosition(
                function (position) {
                    latitudeInput.value = position.coords.latitude.toFixed(6);
                    longitudeInput.value = position.coords.longitude.toFixed(6);
                    btnLokasi.disabled = false;
                    btnLokasi.innerHTML = '<i class="bi bi-geo-fill me-1"></i> Isi Lokasi Saya';
                },
                function (error) {
                    let message = "";
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            message = "Izin lokasi ditolak oleh pengguna.";
                            break;
                        case error.POSITION_UNAVAILABLE:
                            message = "Informasi lokasi tidak tersedia.";
                            break;
                        case error.TIMEOUT:
                            message = "Permintaan lokasi timeout.";
                            break;
                        default:
                            message = "Terjadi kesalahan saat mengambil lokasi.";
                            break;
                    }
                    alert(message + " Pastikan izin lokasi diaktifkan di browser Anda.");
                    btnLokasi.disabled = false;
                    btnLokasi.innerHTML = '<i class="bi bi-geo-fill me-1"></i> Isi Lokasi Saya';
                },
                { timeout: 10000 }
            );
        } else {
            alert('Browser Anda tidak mendukung Geolocation.');
        }
    });
});
</script>

<!-- Script Validasi Umur dan Bulan Kandungan -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const umurInput = document.getElementById('umur');
    const bulanKandunganInput = document.getElementById('bulan_kandungan');

    function limitToTwoDigits(e) {
        if (e.target.value.length > 2) {
            e.target.value = e.target.value.slice(0, 2);
        }
    }

    umurInput.addEventListener('input', limitToTwoDigits);
    bulanKandunganInput.addEventListener('input', limitToTwoDigits);
});
</script>

<!-- Script Validasi NIK hanya angka -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const nikInput = document.getElementById('nik');
    nikInput.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '');
    });
});
</script>

<!-- Script Toggle Bulan Kandungan -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const kategoriSelect = document.getElementById('kategori');
    const bulanKandunganGroup = document.getElementById('bulan_kandungan_group');
    const bulanKandunganInput = document.getElementById('bulan_kandungan');

    function toggleBulanKandungan() {
        if (kategoriSelect.value === 'ibu_hamil') {
            bulanKandunganGroup.classList.remove('d-none');
        } else {
            bulanKandunganGroup.classList.add('d-none');
            bulanKandunganInput.value = '';
        }
    }

    kategoriSelect.addEventListener('change', toggleBulanKandungan);
    toggleBulanKandungan();
});
</script>

@endsection
