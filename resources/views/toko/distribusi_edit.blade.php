<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <title>Edit Distribusi</title>
</head>
<body>
   <div class="container mt-5">
        <div class="card p-4 shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">
                Edit Distribusi
            </div>
            <div class="card-body">
            <form action="{{ route('distribusi.update', $distribusi->id) }}" method="POST">
        @csrf
        @method('PUT')

            <div class="mb-3">
                <label for="jumlah_distribusi" class="form-label fw-semibold">Jumlah Distribusi</label>
                <input type="number" class="form-control" id="jumlah_distribusi" name="jumlah_distribusi" value="{{ old('jumlah_distribusi', $distribusi->jumlah_distribusi) }}" required>
            </div>

            <div class="mb-3">
                <label for="tujuan_distribusi" class="form-label fw-semibold">Tujuan Distribusi</label>
                <input type="text" class="form-control" id="tujuan_distribusi" name="tujuan_distribusi" value="{{ old('tujuan_distribusi', $distribusi->tujuan_distribusi) }}" required>
            </div>

            <div class="mb-3">
                <label for="tanggal_distribusi" class="form-label fw-semibold">Tanggal Distribusi</label>
                <input type="date" class="form-control" id="tanggal_distribusi" name="tanggal_distribusi" value="{{ old('tanggal_distribusi', $distribusi->tanggal_distribusi) }}" required>
            </div>
            <div class="mb-3">
           <label for="status" class="form-label fw-semibold">status</label>
                <select class="form-select" id="status" name="status" required>
                <option value="pending" {{ old('status', $distribusi->status) == 'pending' ? 'selected' : '' }}>
                    Pending
                </option>
                <option value="dikirim" {{ old('status', $distribusi->status) == 'dikirim' ? 'selected' : '' }}>
                    Dikirim
                </option>
                    <option value="diterima" {{ old('status', $distribusi->status) == 'diterima' ? 'selected' : '' }}>
                        Diterima
                </select>
            </td>
            </tr>
            <tr>
            <td>
                <button type="submit" class="btn btn-primary">
                    Update
                </button>
            <td>
               <a href="{{ route('distribusi.index') }}">kembali</a>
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
