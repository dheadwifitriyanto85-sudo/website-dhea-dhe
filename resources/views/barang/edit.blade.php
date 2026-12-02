@extends('layout')

@section('content')
<div class="container mt-5 mb-5 p-4 bg-light rounded shadow-sm" style="max-width: 800px;">
    <h3 class="text-center mb-3" style="color: #495057; font-weight: 600;">Edit Barang</h3>
    <hr class="mb-4" style="border-top: 3px solid #0d6efd; opacity: 1;">

    <form action="{{ route('barang.update', $barang->id) }}" method="post">
    @csrf
    @method('PUT')
                        
        <div class="mb-3">
        <label class="form-label">Kode Barang</label>
        <input type="text" class="form-control" name="kode_brng" value="{{ $barang->kode_brng }}" required>
        </div>

        <div class="mb-3">
        <label class="form-label">Nama Barang</label>
        <input type="text" class="form-control" name="nama_brng" value="{{ $barang->nama_brng }}" required>
        </div>

        <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="text" class="form-control" name="harga" value="{{ $barang->harga }}" required>
        </div>

        <div class="mb-3">
        <label class="form-label">Merek</label>
        <input type="text" class="form-control" name="merek" value="{{ $barang->merek }}" required>
        </div>

        <div class="mb-3">
        <label class="form-label">Jumlah</label>
        <input type="text" class="form-control" name="jumlah" value="{{ $barang->jumlah }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection