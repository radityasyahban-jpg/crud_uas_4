
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop IT - Universitas Pamulang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7fa;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #198754;
        }

        .navbar-brand {
            color: white !important;
            font-size: 21px;
        }

        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                        url("{{ asset('images/background-login.webp') }}");
            background-size: cover;
            background-position: center;
            color: white;
            padding: 90px 20px;
            text-align: center;
        }

        .hero h1 {
            font-weight: bold;
        }

        .workshop-section {
            padding: 50px 0;
        }

        .workshop-card {
            height: 100%;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        .workshop-card img {
            height: 200px;
            width: 100%;
            object-fit: cover;
        }

        .footer {
            background-color: #198754;
            color: white;
            padding: 20px;
            text-align: center;
            margin-top: 40px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <img src="{{ asset('images/logo-workshop.webp') }}"
                     alt="Logo Workshop IT"
                     style="width: 45px; height: 45px; object-fit: cover; border-radius: 50%;">

                <span class="fw-bold">WORKSHOP IT</span>
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('home') }}">Beranda</a>
                    </li>

                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('login') }}" class="btn btn-light text-success fw-bold">
                            Login Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="container">
            <h1>Selamat Datang di Workshop IT</h1>

            <p class="lead mt-3">
                Temukan berbagai kegiatan workshop teknologi informasi
                yang menarik dan bermanfaat.
            </p>

            <a href="#workshop" class="btn btn-success btn-lg mt-3">
                Lihat Workshop
            </a>
        </div>
    </section>

    <!-- DATA WORKSHOP -->
    <section class="workshop-section" id="workshop">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="fw-bold">Daftar Workshop IT</h2>
                <p class="text-muted">
                    Informasi kegiatan workshop yang tersedia
                </p>
            </div>

            <div class="row g-4">

                @forelse ($workshops as $workshop)

                    <div class="col-md-6 col-lg-4">
                        <div class="card workshop-card">

                            @if ($workshop->gambar)
                                <img src="{{ asset($workshop->gambar) }}"
                                     class="card-img-top"
                                     alt="{{ $workshop->tema }}">
                            @else
                                <img src="https://via.placeholder.com/400x200?text=Workshop+IT"
                                     class="card-img-top"
                                     alt="Workshop IT">
                            @endif

                            <div class="card-body">

                                <h5 class="card-title fw-bold">
                                    {{ $workshop->tema }}
                                </h5>

                                <p class="card-text">
                                    <strong>Pembicara:</strong>
                                    {{ $workshop->pembicara }}
                                </p>

                                <p class="card-text">
                                    <strong>Lokasi:</strong>
                                    {{ $workshop->lokasi }}
                                </p>

                                <p class="card-text">
                                    <strong>Tanggal:</strong>
                                    {{ \Carbon\Carbon::parse($workshop->tanggal)->format('d-m-Y') }}
                                </p>

                                <p class="card-text">
                                    <strong>Penyelenggara:</strong>
                                    {{ $workshop->penyelenggara }}
                                </p>

                            </div>
                        </div>
                    </div>

                @empty

                    <div class="col-12 text-center">
                        <div class="alert alert-info">
                            Belum ada data workshop.
                        </div>
                    </div>

                @endforelse

            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <p class="mb-0">
                &copy; 2026 Workshop IT - Universitas Pamulang.
                All Rights Reserved.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
