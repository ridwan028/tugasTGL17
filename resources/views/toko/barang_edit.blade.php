<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <title>Edit Barang</title>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card p-4 shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">
                Edit Barang
            </div>
            <div class="card-body">
            <form action="{{ route('barang.update', $barang->id) }}" method="POST">
        @csrf
        @method('PUT')


            <div class="mb-3">
                <label for="nama_barang" class="form-label fw-semibold">Nama Barang</label>
                <input type="text" class="form-control" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required>
            </div>

            <div class="mb-3">
                <label for="asal_barang" class="form-label fw-semibold">Asal Barang</label>
                <input type="text" class="form-control" id="asal_barang" name="asal_barang" value="{{ old('asal_barang', $barang->asal_barang) }}" required>
            </div>

            <div class="mb-3">
                <label for="jumlah_barang" class="form-label fw-semibold">Jumlah</label>
                <input type="number" class="form-control" id="jumlah_barang" name="jumlah_barang" min="0" value="{{ old('jumlah_barang', $barang->jumlah_barang) }}" required>
            </div>

            <div class="mb-3">
    k        <label for="kategori" class="form-label fw-semibold">kategory</label>
                <select class="form-select" id="kategori" name="kategori" required>
                <option value="elektronik" {{ old('kategori', $barang->kategori) == 'elektronik' ? 'selected' : '' }}>
                    Elektronik
                </option>
                <option value="alat tulis" {{ old('kategori', $barang->kategori) == 'alat tulis' ? 'selected' : '' }}>
                    Alat Tulis
                </option>
                    <option value="perkakas" {{ old('kategori', $barang->kategori) == 'perkakas' ? 'selected' : '' }}>
                        Perkakas
                </select>
                <option value="lainnya" {{ old('kategori', $barang->kategori) == 'lainnya' ? 'selected' : '' }}>
                </option>
            </td>
            </tr>
            <tr>
            <td>
                <button type="submit" class="btn btn-primary">
                    Update
                </button>
            <td>
                <button class="btn btn-secondary text-white"
                    onclick="window.location.href='{{ route('barang.index') }}'">
                    Cancel
                </button>
            </td>
            </tr>
        </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
