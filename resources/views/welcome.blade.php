<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring MBG - SMPN 1 Sumenep</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .hero-section { 
            background: linear-gradient(135deg, #0d6efd 0%, #0049b8 100%); 
            color: white; 
            padding: 80px 0; 
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
        }
        .card { 
            border: none; 
            border-radius: 15px; 
            transition: transform 0.2s, box-shadow 0.2s; 
        }
        .card:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important; 
        }
        .badge-nutrisi {
            font-size: 0.75rem;
            padding: 5px 10px;
            border-radius: 8px;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-shield-check me-2 text-primary"></i>MBG Monitoring
            </a>
            <div class="ms-auto">
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3 rounded-pill">
                    <i class="bi bi-person-lock me-1"></i> Login Admin
                </a>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center shadow-sm">
        <div class="container">
            <h1 class="display-4 fw-bold">Makan Bergizi Gratis</h1>
            <p class="lead">Transparansi Menu Nutrisi dan Anggaran Harian - SMPN 1 Sumenep</p>
        </div>
    </header>

    <main class="container my-5">
        <div class="row g-4">
            <div class="col-md-8">
                <h4 class="mb-4 fw-bold text-dark">
                    <i class="bi bi-egg-fried text-primary me-2"></i>Menu Hari Ini
                </h4>
                <div class="row">
                    @forelse($menus as $menu)
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm h-100 border-start border-primary border-4">
                            <div class="card-body d-flex flex-column justify-content-between p-4">
                                <div>
                                    <h5 class="card-title text-primary fw-bold mb-2">{{ $menu->nama_menu }}</h5>
                                </div>
                                
                                <div>
                                    <div class="mb-3">
                                        <h6 class="text-secondary fw-bold mb-2" style="font-size: 0.8rem;">KANDUNGAN GIZI:</h6>
                                        <div class="d-flex flex-wrap gap-1">
                                            <span class="badge-nutrisi bg-primary text-white">
                                                <i class="bi bi-lightning-charge-fill"></i> {{ $menu->kalori }} kkal
                                            </span>
                                            <span class="badge-nutrisi bg-success text-white">
                                                <i class="bi bi-egg-fill"></i> {{ $menu->protein ?? '0' }}g Prot
                                            </span>
                                            <span class="badge-nutrisi bg-warning text-dark">
                                                <i class="bi bi-breadcrumbs-fill"></i> {{ $menu->karbohidrat ?? '0' }}g Karbo
                                            </span>
                                            <span class="badge-nutrisi bg-danger text-white">
                                                <i class="bi bi-droplet-fill"></i> {{ $menu->lemak ?? '0' }}g Lemak
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <hr class="text-muted my-2">
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <small class="text-secondary">Harga Porsi</small>
                                        <span class="fw-bold text-success fs-5">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="alert alert-warning border-0 shadow-sm py-3" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> Belum ada menu yang diinput hari ini.
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>

            <div class="col-md-4">
                <h4 class="mb-4 fw-bold text-dark">
                    <i class="bi bi-wallet2 text-success me-2"></i>Info Anggaran
                </h4>
                <div class="card bg-white p-4 shadow-sm border-top border-success border-4">
                    @forelse($anggarans as $anggaran)
                    <div class="mb-3 border-bottom pb-3">
                        <small class="text-muted d-block fw-semibold mb-1">
                            <i class="bi bi-calendar-event me-1"></i>
                            {{ \Carbon\Carbon::parse($anggaran->tanggal)->format('d M Y') }}
                        </small>
                        
                        <h4 class="mb-1 text-success fw-bold">Rp {{ number_format($anggaran->total_harga, 0, ',', '.') }}</h4>
                        
                        <div class="my-2" style="font-size: 0.85rem;">
                            <span class="text-secondary d-block">Menu: <strong>{{ $anggaran->menu->nama_menu ?? 'Menu Terhapus' }}</strong></span>
                            <span class="text-secondary d-block">Kuota: <strong>{{ number_format($anggaran->jumlah_siswa) }} Porsi</strong></span>
                        </div>
                        
                        <span class="badge bg-light text-secondary border">Sumber: {{ $anggaran->sumber_dana }}</span>
                    </div>
                    @empty
                    <p class="text-center text-muted py-3">Data anggaran belum tersedia.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <footer class="text-center py-4 bg-white border-top mt-5">
        <p class="mb-0 text-muted">&copy; 2026 Monitoring MBG - SMPN 1 Sumenep</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>