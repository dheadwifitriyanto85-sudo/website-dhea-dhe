@extends('layout')

@section('content')
<div class="container mt-5 mb-5 p-4 bg-light rounded shadow-sm">
    <h1>Data Transaksi</h1>
    <a href="{{ route('transaksi.create') }}" class="btn btn-success mb-3">+ Add Transaksi</a>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-primary">
            <tr>
                <th scope="col">No</th>
                <th scope="col">Kode Transaksi</th>
                <th scope="col">Kode Barang</th>
                <th scope="col">Jumlah</th>
                <th scope="col">Sub Total</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksis as $index => $transaksi)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $transaksi->kode_trx }}</td>
                    <td>{{ $transaksi->kode_brng }}</td>
                    <td>{{ $transaksi->jumlah}}</td>
                    <td>Rp {{ number_format($transaksi -> sub_total, 0, ', ', ',') }}</td>
                    <td>
                        <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('transaksi.destroy', $transaksi->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection