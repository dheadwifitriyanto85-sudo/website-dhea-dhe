@extends('layout')

@section('content')
<div class="container mt-5 mb-5 p-4 bg-light rounded shadow-sm">
    <h1>Data Barang</h1>
    <a href="{{ route('barang.create') }}" class="btn btn-success mb-3">+ Add Barang</a>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-primary">
            <tr>
                <th scope="col">No</th>
                <th scope="col">Kode Barang</th>
                <th scope="col">Nama Barang</th>
                <th scope="col">Harga</th>
                <th scope="col">Merek</th>
                <th scope="col">Jumlah</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barangs as $index => $barang)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $barang->kode_brng }}</td>
                    <td>{{ $barang->nama_brng }}</td>
                    <td>Rp {{ number_format($barang ->harga, 0, ', ', ',') }}</td>
                    <td>{{ $barang->merek }}</td>
                    <td>{{ $barang->jumlah }}</td>
                    <td>
                        <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" style="display:inline">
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