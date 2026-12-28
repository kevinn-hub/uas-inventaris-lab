@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')

<h3>Detail Barang</h3>

<table class="table table-bordered table-striped">
    <tr>
        <th width="200">Kode Barang</th>
        <td>{{ $barang->kode_barang }}</td>
    </tr>
    <tr>
        <th>Nama Barang</th>
        <td>{{ $barang->nama_barang }}</td>
    </tr>
    <tr>
        <th>Kategori</th>
        <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
    </tr>
    <tr>
        <th>Tahun Pengadaan</th>
        <td>{{ $barang->tahun_pengadaan }}</td>
    </tr>
    <tr>
        <th>Jumlah</th>
        <td>{{ $barang->jumlah }}</td>
    </tr>
    <tr>
        <th>Lokasi</th>
        <td>{{ $barang->lokasi ?? '-' }}</td>
    </tr>
</table>

<a href="{{ route('barang.index') }}" class="btn btn-secondary">
    Kembali
</a>

<a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning">
    Edit
</a>

@endsection