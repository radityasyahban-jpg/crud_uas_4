
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Workshop IT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #212529;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
            color: white;
        }

        .sidebar h4 {
            text-align: center;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            color: #c2c7d0;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 5px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #0d6efd;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px;
        }

        .topbar {
            background: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .dashboard-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h4>WORKSHOP IT</h4>

    <a href="{{ route('admin.dashboard') }}" class="active">
        Dashboard
    </a>

    <a href="{{ route('workshops.index') }}">
        Data Workshop
    </a>

    <a href="{{ route('home') }}" target="_blank">
        Halaman Publik
    </a>

    <form action="{{ route('logout') }}" method="POST" class="mt-4">
        @csrf
        <button type="submit" class="btn btn-danger w-100">
            Logout
        </button>
    </form>
</div>

<div class="main-content">

    <div class="topbar d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Dashboard Admin</h5>

        <span class="text-muted">
            Admin: {{ Auth::user()->name }}
        </span>
    </div>

    <div class="mb-4">
        <h3 class="fw-bold">Dashboard</h3>
        <p class="text-muted">
            Selamat datang di halaman pengelolaan Workshop IT.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-6 col-xl-4">
            <div class="card dashboard-card">
                <div class="card-body p-4">
                    <h6 class="text-muted">Total Workshop</h6>

                    <h2 class="fw-bold text-primary">
                        {{ \App\Models\Workshop::count() }}
                    </h2>

                    <a href="{{ route('workshops.index') }}" class="btn btn-primary btn-sm mt-2">
                        Lihat Data
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card dashboard-card">
                <div class="card-body p-4">
                    <h6 class="text-muted">Pengelolaan Data</h6>

                    <h5 class="fw-bold mt-3">Data Workshop IT</h5>

                    <a href="{{ route('workshops.index') }}" class="btn btn-success btn-sm mt-2">
                        Kelola Workshop
                    </a>
                </div>
            </div>
        </div>

    </div>

    <div class="card dashboard-card mt-4">
        <div class="card-body p-4">
            <h5 class="fw-bold">Informasi Sistem</h5>
            <p class="text-muted mb-0">
                Sistem Informasi Pengelolaan Data Workshop IT.
                Admin dapat menambah, melihat, mengubah, menghapus,
                dan mencetak data workshop.
            </p>
        </div>
    </div>

</div>

</body>
</html>
