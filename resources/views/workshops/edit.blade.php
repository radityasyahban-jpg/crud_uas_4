
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Workshop IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('workshops.index') }}">
            WORKSHOP IT
        </a>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Edit Data Workshop</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('workshops.update', $workshop->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Gambar Workshop</label><br>

                    @if ($workshop->gambar)
                        <img src="{{ asset($workshop->gambar) }}"
                             width="120"
                             height="90"
                             style="object-fit: cover;"
                             class="mb-2 rounded"
                             alt="{{ $workshop->tema }}">
                    @else
                        <p class="text-muted">Belum ada gambar.</p>
                    @endif

                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept="image/*">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar.
                    </small>

                    @error('gambar')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tema Workshop</label>
                    <input type="text"
                           name="tema"
                           class="form-control"
                           value="{{ old('tema', $workshop->tema) }}">

                    @error('tema')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Pembicara</label>
                    <input type="text"
                           name="pembicara"
                           class="form-control"
                           value="{{ old('pembicara', $workshop->pembicara) }}">

                    @error('pembicara')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi</label>
                    <input type="text"
                           name="lokasi"
                           class="form-control"
                           value="{{ old('lokasi', $workshop->lokasi) }}">

                    @error('lokasi')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Workshop</label>
                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           value="{{ old('tanggal', $workshop->tanggal) }}">

                    @error('tanggal')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Penyelenggara</label>
                    <input type="text"
                           name="penyelenggara"
                           class="form-control"
                           value="{{ old('penyelenggara', $workshop->penyelenggara) }}">

                    @error('penyelenggara')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('workshops.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>
        </div>
    </div>
</div>

</body>
</html>
