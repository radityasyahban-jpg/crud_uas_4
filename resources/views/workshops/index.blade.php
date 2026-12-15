
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Workshop IT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.3.2/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        .dt-container {
            width: 100%;
        }

        table.dataTable {
            width: 100% !important;
        }

        .dt-paging {
            margin-top: 10px;
        }
    </style>
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary shadow">
    <div class="container">
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand fw-bold">
            WORKSHOP IT
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-light btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container-fluid px-4 py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Workshop IT</h3>
            <p class="text-muted mb-0">Kelola data kegiatan workshop IT.</p>
        </div>

        <div>
            <a href="{{ route('workshops.pdf') }}" class="btn btn-danger me-2">
                Export PDF
            </a>

            <a href="{{ route('workshops.create') }}" class="btn btn-primary">
                + Tambah Workshop
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">

            <table id="tabelWorkshop" class="table table-bordered table-hover align-middle w-100">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>ID Workshop</th>
                        <th>Gambar</th>
                        <th>Tema</th>
                        <th>Pembicara</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Penyelenggara</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($workshops as $workshop)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                WS{{ str_pad($workshop->id, 3, '0', STR_PAD_LEFT) }}
                            </td>

                            <td>
                                @if ($workshop->gambar)
                                    <img src="{{ asset($workshop->gambar) }}"
                                         width="80"
                                         height="60"
                                         style="object-fit: cover;"
                                         class="rounded"
                                         alt="{{ $workshop->tema }}">
                                @else
                                    <span class="text-muted">Tidak ada gambar</span>
                                @endif
                            </td>

                            <td>{{ $workshop->tema }}</td>
                            <td>{{ $workshop->pembicara }}</td>
                            <td>{{ $workshop->lokasi }}</td>
                            <td>{{ $workshop->tanggal }}</td>
                            <td>{{ $workshop->penyelenggara }}</td>

                            <td>
                                <a href="{{ route('workshops.edit', $workshop->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('workshops.destroy', $workshop->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if ($workshops->isEmpty())
                <p class="text-center text-muted mt-3">
                    Belum ada data workshop.
                </p>
            @endif

        </div>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mt-3">
        Kembali ke Dashboard
    </a>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.3.2/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        $('#tabelWorkshop').DataTable({
            scrollX: true,
            pageLength: 5,
            lengthMenu: [5, 10, 25, 50],
            pagingType: 'simple',

            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Data tidak ditemukan",
                emptyTable: "Belum ada data workshop",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Selanjutnya"
                }
            }
        });
    });
</script>

</body>
</html>
