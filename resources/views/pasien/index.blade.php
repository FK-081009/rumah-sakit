<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Data Pasien - Rumah Sakit</title>
</head>
<body>
  <div class="container mt-4">
    <h1 class="text-center mb-4">Data Pasien Rumah Sakit</h1>
    <a href="{{ route('pasien.create') }}" class="btn btn-success mb-3">Tambah Pasien +</a>

    @if ($message = Session::get('success'))
      <div class="alert alert-success">{{ $message }}</div>
    @endif

    <table class="table table-bordered">
      <thead>
        <tr>
          <th>No</th>
          <th>No. RM</th>
          <th>Nama Pasien</th>
          <th>Jenis Kelamin</th>
          <th>Alamat</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @php $no = 1; @endphp
        @foreach ($data as $row)
        <tr>
          <td>{{ $no++ }}</td>
          <td>{{ $row->no_rm }}</td>
          <td>{{ $row->nama_pasien }}</td>
          <td>{{ $row->jenis_kelamin }}</td>
          <td>{{ $row->alamat }}</td>
          <td>
            <a href="{{ route('pasien.edit', $row->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <a href="{{ route('pasien.destroy', $row->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data?')">Delete</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</body>
</html>