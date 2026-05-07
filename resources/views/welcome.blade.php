<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring MBG - SMPN 1 Sumenep</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .hero-section { background: #0d6efd; color: white; padding: 60px 0; }
        .card { border: none; border-radius: 15px; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">MBG Monitoring</a>
            <div class="ms-auto">
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-person-lock"></i> Login Admin
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Makan Bergizi Gratis</h1>
            <p class="lead">Monitoring Menu dan Anggaran Harian - SMPN 1 Sumenep</p>
        </div>
    </header>

    <main class="container my-5">
        <div class="row">
            <!-- Kolom Menu Makanan -->
            <div class="col-md-8">
                <h4 class="mb-4"><i class="bi bi-egg-fried text-primary"></i> Menu Hari Ini</h4>
                <div class="row">
                    @forelse($menus as $menu)
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title text-primary">{{ $menu->nama_menu }}</h5>
                                <p class="card-text text-muted">{{ $menu->deskripsi }}</p>
                                <div class="d-flex justify-content-between">
                                    <span class="badge bg-info text-dark">{{ $menu->kalori }} kkal</span>
                                    <span class="fw-bold text-success">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="alert alert-warning">Belum ada menu yang diinput hari ini.</div>
                    @endforelse
                </div>
            </div>

            <!-- Kolom Anggaran -->
            <div class="col-md-4">
                <h4 class="mb-4"><i class="bi bi-wallet2 text-primary"></i> Info Anggaran</h4>
                <div class="card bg-light border-0 p-3 shadow-sm">
                    @forelse($anggarans as $anggaran)
                    <div class="mb-3 border-bottom pb-2">
                        <small class="text-muted d-block">{{ $anggaran->tanggal }}</small>
                        <h5 class="mb-1 text-dark">Rp {{ number_format($anggaran->total_anggaran, 0, ',', '.') }}</h5>
                        <small class="text-secondary">Sumber: {{ $anggaran->sumber_dana }}</small>
                    </div>
                    @empty
                    <p class="text-center">Data anggaran belum tersedia.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <footer class="text-center py-4 text-muted">
        <p>&copy; 2026 Monitoring MBG - SMPN 1 Sumenep</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>