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

.form-section, .table-section {
  flex: 1 1 45%;
  min-width: 300px;
}

.form-section {
  background-color: #f9f9f9;
  padding: 15px;
  border-radius: 8px;
  box-shadow: 0 0 5px rgba(0,0,0,0.1);
}

.table-section {
  overflow-x: auto;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th, td {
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
  justify-content: center; /* Bisa diganti dengan flex-end atau flex-start */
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
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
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

<div class="card">
    <h1>form distribusi</h1>
    <div class="form-section">
        <div class="card-body">
            <form action="{{ route('distribusi.store') }}" method="POST">
                @csrf
                <label for="barang_id">pilih barang</label>
                <select name="barang_id" id="barang_id"class="form-select mb-3" required>
                    <option value="" disabled selected>Pilih Barang</option>
                    @foreach($barang as $item)
                        <option value="{{ $item->id }}">{{ $item->nama_barang }}</option>
                    @endforeach
                </select>
                <div class="mb-3">
                    <label for="jumlah_distribusi" class="form-label fw-semibold">Jumlah Distribusi</label>
                    <input type="number" class="form-control" id="jumlah_distribusi" name="jumlah_distribusi" min="0" required>
                </div>
                <div class="mb-3">
                    <label for="tujuan_distribusi" class="form-label fw-semibold">Tujuan Distribusi</label>
                    <input type="text" class="form-control" id="tujuan_distribusi" name="tujuan_distribusi" required>
                </div>
                <div class="mb-3">
                    <label for="tanggal_distribusi" class="form-label fw-semibold">Tanggal Distribusi</label>
                    <input type="date" class="form-control" id="tanggal_distribusi" name="tanggal_distribusi" required>
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label fw-semibold">Status</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="pending">Pending</option>
                        <option value="dikirim">Dikirim</option>
                        <option value="diterima">Diterima</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>

        <div class="table-section">
            <div class="navbar">
            <form action="{{ route('distribusi.search') }}" method="GET">
                @csrf
                <div class="input-group">
                    <input type="text" class="form-control" name="search" placeholder="Search...">
                    <button class="btn btn-outline-secondary" type="submit">Search</button>
                </div>
            </form>
            @if (request()->query('search'))
            <button onclick="window.location='{{ route('distribusi.index') }}'" class="btn btn-secondary mb-3">
                kembali
            </button>
            @endif
            </div>
        </div>
        <h1>Data Distribusi</h1>
        <div class="table-section">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Barang</th>
                        <th>Jumlah Distribusi</th>
                        <th>Tujuan Distribusi</th>
                        <th>Tanggal Distribusi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($distribusi as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->barang->nama_barang }}</td>
                        <td>{{ $item->jumlah_distribusi }}</td>
                        <td>{{ $item->tujuan_distribusi }}</td>
                        <td>{{ $item->tanggal_distribusi }}</td>
                        <td>{{ $item->status }}</td>
                        <td>
                            <a href="{{ route('distribusi.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('distribusi.destroy', $item->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pagination-container">
                {{ $distribusi->links() }}

        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
