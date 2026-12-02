@extends('layout')

@section('content')
<div class="container mt-5 mb-5 p-4 bg-light rounded shadow-sm" style="max-width: 800px;">
    <h3 class="text-center mb-3" style="color: #495057; font-weight: 600;">Tambah Transaksi</h3>
    <hr class="mb-4" style="border-top: 3px solid #0d6efd; opacity: 1;">
               
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label">Kode Transaksi</label>
                    <input type="text" class="form-control" name="kode_trx" value="otomatis" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kode Barang</label>
                    <select class="form-control" name="kode_brng" required>
                        <option value="">-- Pilih Kode Barang --</option>
                        @foreach($barangs as $barang)
                            <option value="{{ $barang->kode_brng }}">
                                {{ $barang->kode_brng }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" class="form-control" name="jumlah" required min="1" placeholder>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sub Total</label>
                    <input type="number" class="form-control" name="sub_total" value="Dihitung otomatis oleh sistem saat disimpan" readonly>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="exampleCheck1">
                    <label class="form-check-label" for="exampleCheck1">Check me out</label>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection