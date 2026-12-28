@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')

<h3>Tambah Barang</h3>

<form method="POST" action="{{ route('barang.store') }}" novalidate>
    @csrf

    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="kategori_id"
            class="form-select @error('kategori_id') is-invalid @enderror">
            <option value="">Pilih Kategori</option>
            @foreach ($kategoris as $kategori)
                <option value="{{ $kategori->id }}"
                    {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                    {{ $kategori->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Kode Barang</label>
        <input type="text" name="kode_barang"
            class="form-control @error('kode_barang') is-invalid @enderror"
            value="{{ old('kode_barang') }}" maxlength="20">
        @error('kode_barang')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Barang</label>
        <input type="text" name="nama_barang"
            class="form-control @error('nama_barang') is-invalid @enderror"
            value="{{ old('nama_barang') }}" maxlength="100">
        @error('nama_barang')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Tahun Pengadaan</label>
        <input type="number" name="tahun_pengadaan"
            class="form-control @error('tahun_pengadaan') is-invalid @enderror"
            value="{{ old('tahun_pengadaan') }}" min="2000" max="2026">
        @error('tahun_pengadaan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah"
            class="form-control @error('jumlah') is-invalid @enderror"
            value="{{ old('jumlah') }}" min="0">
        @error('jumlah')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Lokasi</label>
        <textarea name="lokasi"
            class="form-control @error('lokasi') is-invalid @enderror"
            rows="3">{{ old('lokasi') }}</textarea>
        @error('lokasi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
</form>

@endsection
