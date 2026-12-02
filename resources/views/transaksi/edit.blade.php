@extends('layout')

@section('content')
<div class="container mt-5 mb-5 p-4 bg-light rounded shadow-sm" style="max-width: 800px;">
    <h3 class="text-center mb-3" style="color: #495057; font-weight: 600;">Edit Transaksi</h3>
    <hr class="mb-4" style="border-top: 3px solid #0d6efd; opacity: 1;">
    
    <form action="{{ route('transaksi.update',$transaksi->id) }}" method="post">
    @csrf
    @method('PUT')
    <div class="mb-3">
    <label class="form-label">Kode Transaksi</label>
    <input type="text" class="form-control" name="kode_trx" value="{{$transaksi->kode_trx}}" required>

</div>
<div class="mb-3">
    <label class="form-label">Kode Barang</label>
    <input type="text" class="form-control" name="kode_brng" value="{{$transaksi->kode_brng}}" required>
</div>

<div class="mb-3">
    <label class="form-label">Jumlah</label>
    <input type="text" class="form-control" name="jumlah" value="{{$transaksi->jumlah}}" required>
</div>

<div class="mb-3">
    <label class="form-label">Sub Total</label>
    <input type="text" class="form-control" name="sub_total" value="{{$transaksi->sub_total}}" required>
</div>

<div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="exampleCheck1">
        <label class="form-check-label" for="exampleCheck1">Check me out</label>
</div>

    <button type="submit" class="btn btn-primary">update</button>
    <a href="{{route('transaksi.index')}}" class="btn btn-success">simpan</a>
</div>
</form>
</div>
@endsection

