<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <title>Document</title>
</head>

<body>
    <style>
        .container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: space-between;
            padding: 20px;
        }

        .form-section,
        .table-section {
            flex: 1 1 45%;
            min-width: 300px;
        }

        .form-section {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .table-section {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
        }

        .pagination-container {
            display: flex;
            justify-content: center;
            /* Bisa diganti dengan flex-end atau flex-start */
            margin-top: 15px;
        }

        .pagination {
            list-style: none;
            display: flex;
            gap: 8px;
            padding: 0;
        }

        .pagination li a {
            display: block;
            padding: 8px 12px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }

        .pagination li a:hover {
            background-color: #0056b3;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background-color: #f8f9fa;
        }

        .btn-logout {
            background-color: #000;
            color: #fff;
            border: none;
            cursor: pointer;
            margin-right: 80px;
        }

        .card {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            background-color: #ffffff;
        }
    </style>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Toko Online</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link active" href="barang">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="distribusi">distribusi</a>
                    </li>

                </ul>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-logout" style="margin-right: 80px;">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="card">
        <h1>Form Barang</h1>
        <div class="form-section">
            <div class="card-body">
                <form action="{{ route('barang.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nama_barang">Nama barang:</label>
                        <input type="text" class="form-control" id="nama_barang" name="nama_barang">
                    </div>
                    <div class="mb-3">
                        <label for="asal_barang">Asal barang:</label>
                        <input type="text" class="form-control" name="asal_barang" id="asal_barang">
                    </div>
                    <div class="mb-3">
                        <label for="jumlah_barang">Jumlah:</label>
                        <input type="number" class="form-control" name="jumlah_barang" id="jumlah_barang">
                    </div>
                    <div class="mb-3">
                        <label for="kategori">Category:</label>
                        <select class="form-control" name="kategori" id="kategori">
                            <option value="" disabled selected> >---Pilih Kategori---< </option>
                            <option value="elektronik">elektronik</option>
                            <option value="alat tulis">alat tulis</option>
                            <option value="perkakas">perkakas</option>
                            <option value="lainnya">lainnya</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <input type="submit" value="Submit" class="btn btn-primary">
                    </div>
                </form>
            </div>
        </div>
        <br><br>
        <div class="table-section">
            <div class="navbar">
                <form action="{{ route('barang.search') }}" method="GET">
                    @csrf
                    <div class="input-group">
                        <input type="text" class="form-control" name="query" placeholder="Search...">
                        <button class="btn btn-outline-secondary" type="submit">Search</button>
                    </div>
                </form>
                @if (request()->query('query'))
                    <button onclick="window.location='{{ route('barang.index') }}'" class="btn btn-secondary mb-3">
                        Kembali
                    </button>
                @endif
            </div>
            <h1>Data Barang</h1>
            <div class="table-section">
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>no</th>
                                <th>Nama barang</th>
                                <th>asal barang</th>
                                <th>Jumlah</th>
                                <th>Category</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($barang as $b)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $b->nama_barang }}</td>
                                    <td>{{ $b->asal_barang }}</td>
                                    <td>{{ $b->jumlah_barang }}</td>
                                    <td>{{ $b->kategori }}</td>
                                    <td>
                                        <form action="{{ route('barang.destroy', $b->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger" type="submit"onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                        <a class="btn btn-warning" href="{{ route('barang.edit', $b->id) }}">Edit</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="pagination-container">
        <ul class="pagination">
            {{ $barang->links('pagination::bootstrap-5') }}
        </ul>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
