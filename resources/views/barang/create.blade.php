@extends('layout')

@section('content')
<div class="container mt-5 mb-5 p-4 bg-light rounded shadow-sm" style="max-width: 800px;">
    <h3 class="text-center mb-3" style="color: #495057; font-weight: 600;">Tambah Barang</h3>
    <hr class="mb-4" style="border-top: 3px solid #0d6efd; opacity: 1;">

    <form action="{{ route('barang.store') }}" method="post">
        @csrf
        
        <div class="mb-3">
            <label class="form-label">Kode Barang</label>
            <input type="text" class="form-control" name="kode_brng" placeholder="Masukkan kode barang" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" class="form-control" name="nama_brng" placeholder="Masukkan nama barang" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" class="form-control" name="harga" placeholder="Masukkan harga barang" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Merek</label>
            <input type="text" class="form-control" name="merek" placeholder="Masukkan merek barang" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" class="form-control" name="jumlah" placeholder="Masukkan jumlah barang" required>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="exampleCheck1">
            <label class="form-check-label" for="exampleCheck1">Check me out</label>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <button type="submit" class="btn btn-primary">Simpan Barang</button>
            <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection