@extends('layouts.sidebar')

@section('content')
<div class="container-fluid py-4">
    <h2 class="mb-4">Perbarui Data Ibu Hamil & Menyusui</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong> Periksa kembali data yang diinput.
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('ibu-hamil.update', $ibuHamil->id) }}" method="POST" enctype="multipart/form-data" class="card shadow-sm p-4">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" value="{{ old('nama', $ibuHamil->nama) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">NIK</label>
            <input type="text" name="nik" value="{{ old('nik', $ibuHamil->nik) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Umur</label>
            <input type="number" name="umur" value="{{ old('umur', $ibuHamil->umur) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select" required>
                <option value="ibu_hamil" {{ old('kategori', $ibuHamil->kategori) == 'ibu_hamil' ? 'selected' : '' }}>Ibu Hamil</option>
                <option value="menyusui" {{ old('kategori', $ibuHamil->kategori) == 'menyusui' ? 'selected' : '' }}>Menyusui</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Usia Kandungan (Bulan)</label>
            <input type="number" name="bulan_kandungan" value="{{ old('bulan_kandungan', $ibuHamil->bulan_kandungan) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat', $ibuHamil->alamat) }}</textarea>
        </div>

        <div class="mb-3 row">
            <div class="col-md-3">
                <label class="form-label">RT</label>
                <input type="text" name="rt" value="{{ old('rt', $ibuHamil->rt) }}" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">RW</label>
                <input type="text" name="rw" value="{{ old('rw', $ibuHamil->rw) }}" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Latitude</label>
                <input type="text" name="latitude" value="{{ old('latitude', $ibuHamil->latitude) }}" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Longitude</label>
                <input type="text" name="longitude" value="{{ old('longitude', $ibuHamil->longitude) }}" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Riwayat Kematian</label>
            <select name="riwayat_kematian" class="form-select" required>
                <option value="tidak_ada" {{ old('riwayat_kematian', $ibuHamil->riwayat_kematian) == 'tidak_ada' ? 'selected' : '' }}>Tidak Ada</option>
                <option value="keguguran" {{ old('riwayat_kematian', $ibuHamil->riwayat_kematian) == 'keguguran' ? 'selected' : '' }}>Keguguran</option>
                <option value="bayi_meninggal_3bulan" {{ old('riwayat_kematian', $ibuHamil->riwayat_kematian) == 'bayi_meninggal_3bulan' ? 'selected' : '' }}>Bayi < 3 Bulan</option>
                <option value="bayi_meninggal_1tahun" {{ old('riwayat_kematian', $ibuHamil->riwayat_kematian) == 'bayi_meninggal_1tahun' ? 'selected' : '' }}>Bayi < 1 Tahun</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto (Opsional)</label>
            <input type="file" name="pas_foto" class="form-control">
            @if($ibuHamil->pas_foto)
                <img src="{{ asset('images/' . $ibuHamil->pas_foto) }}" alt="Foto" class="mt-2 rounded" width="100">
            @endif
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1"></i> Simpan Perubahan
        </button>
        <a href="{{ route('ibu-hamil.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left-circle me-1"></i> Kembali
        </a>
    </form>
</div>
@endsection
