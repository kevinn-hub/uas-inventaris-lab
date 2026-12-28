@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')

<h3>Data Barang</h3>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row mb-3">
    <div class="col-md-6">
        <form method="GET" action="{{ route('barang.index') }}" class="d-flex" role="search">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                class="form-control me-2"
                placeholder="Cari kode atau nama barang..."
            >

            <button type="submit" class="btn btn-primary">Cari</button>

            @if ($search)
                <a href="{{ route('barang.index') }}" class="btn btn-secondary ms-2">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="col-md-6 text-end">
        <a href="{{ route('barang.create') }}" class="btn btn-success">
            + Tambah Barang
        </a>
    </div>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Tahun Pengadaan</th>
            <th>Jumlah</th>
            <th>Lokasi</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($barangs as $barang)
            <tr>
                <td>
                    {{ $loop->iteration + ($barangs->currentPage() - 1) * $barangs->perPage() }}
                </td>
                <td>{{ $barang->kode_barang }}</td>
                <td>{{ $barang->nama_barang }}</td>
                <td>{{ $barang->kategori->nama_kategori ?? '-'}}</td>
                <td>{{ $barang->tahun_pengadaan }}</td>
                <td>{{ $barang->jumlah }}</td>
                <td>{{ $barang->lokasi ?? '-' }}</td>
                <td>
                    <a href="{{ route('barang.show', $barang->id) }}" class="btn btn-sm btn-info">
                        Detail
                    </a>

                    <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-sm btn-warning">
                        Edit
                    </a>

                    <form method="POST" action="{{ route('barang.destroy', $barang->id) }}" class="d-inline"
                        onsubmit="return confirm('Hapus {{ $barang->nama_barang }}?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-sm btn-danger">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>

        @empty
            <tr>
                <td colspan="8" class="text-center">
                    Belum ada data barang.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

{{ $barangs->links('pagination::simple-bootstrap-5') }}

@endsection
