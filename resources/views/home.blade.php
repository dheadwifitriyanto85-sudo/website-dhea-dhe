<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Data Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm mb-4">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="/">Dashboard</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Barang
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('barang.index') }}">View Barang</a></li>
                            <li><a class="dropdown-item" href="{{ route('barang.create') }}">Tambah Barang</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Transaksi
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('transaksi.index') }}">View Transaksi</a></li>
                            <li><a class="dropdown-item" href="{{ route('transaksi.create') }}">Tambah Transaksi</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container text-center my-auto py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h1 class="fw-bold mb-3" style="font-size: 2.5rem;">Selamat Datang Di Data Barang</h1>
                <p class="text-muted mb-5" style="font-size: 1.1rem;">
                    Website sederhana untuk mengelola data barang
                </p>
                <div>
                    <a href="{{ route('barang.index') }}" class="btn px-4 py-2 text-white" style="background-color: #5bc0de; border-color: #5bc0de;">
                     Lihat Data Barang
                    </a>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center py-3 text-white mt-auto" style="background-color: #5bc0de;">
        <small>Hak Cipta Oleh Dheaa</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>