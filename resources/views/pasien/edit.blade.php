<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Edit Pasien</title>
</head>
<body>
  <div class="container mt-4">
    <h1 class="text-center mb-4">Edit Data Pasien</h1>
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card">
          <div class="card-body">
            <form action="{{ route('pasien.update', $data->id) }}" method="POST">
              @csrf
              <div class="mb-3">
                <label class="form-label">No. RM</label>
                <input type="text" name="no_rm" class="form-control" value="{{ $data->no_rm }}" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Nama Pasien</label>
                <input type="text" name="nama_pasien" class="form-control" value="{{ $data->nama_pasien }}" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Jenis Kelamin</label><br>
                <input type="radio" name="jenis_kelamin" value="Laki-laki" {{ $data->jenis_kelamin == 'Laki-laki' ? 'checked' : '' }}> Laki-laki<br>
                <input type="radio" name="jenis_kelamin" value="Perempuan" {{ $data->jenis_kelamin == 'Perempuan' ? 'checked' : '' }}> Perempuan
              </div>
              <div class="mb-3">
                <label class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-control" value="{{ $data->alamat }}" required>
              </div>
              <button type="submit" class="btn btn-primary">Update</button>
              <a href="{{ route('pasien.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>