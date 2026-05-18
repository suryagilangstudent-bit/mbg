<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - MBG Monitoring</title>
    <!-- Bootstrap & Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { 
            background-color: #f8f9fa; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        /* Kustomisasi Struktur Sidebar Kiri */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: #94a3b8;
            transition: all 0.3s;
            position: fixed;
            width: 260px;
            z-index: 100;
        }
        .sidebar .brand-section {
            background: rgba(0, 0, 0, 0.2);
            padding: 24px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .sidebar .nav-link {
            color: #94a3b8;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            font-weight: 500;
            transition: all 0.2s;
            border-left: 4px solid transparent;
        }
        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.05);
        }
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(13, 110, 253, 0.15);
            border-left-color: #0d6efd;
        }
        .sidebar .nav-link i {
            font-size: 1.1rem;
            width: 25px;
        }

        /* Konten Utama (Bergeser ke kanan memberikan ruang untuk sidebar) */
        .main-content {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
            transition: all 0.3s;
        }

        /* Topbar Navigasi Atas */
        .topbar {
            background-color: #fff;
            padding: 15px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
        }

        /* Card Statistik Ringkas */
        .stat-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
        }

        /* Responsif untuk Layar Handphone (Sidebar tersembunyi otomatis) */
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -260px;
            }
            .sidebar.active {
                margin-left: 0;
            }
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
            .main-content.active {
                margin-left: 260px;
            }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR UTAMA -->
    <div class="sidebar" id="sidebar">
        <div class="brand-section d-flex align-items-center">
            <i class="bi bi-shield-check text-primary fs-3 me-2"></i>
            <div>
                <h6 class="text-white mb-0 fw-bold">MBG Monitoring</h6>
                <small class="text-muted" style="font-size: 0.75rem;">SMPN 1 Sumenep</small>
            </div>
        </div>
        
        <div class="py-4">
            <small class="text-uppercase text-muted px-4 d-block mb-2 fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Menu Utama</small>
            <nav class="nav flex-column">
                <a class="nav-link active" href="dashboard">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
                <a class="nav-link" href="menu">
                    <i class="bi bi-egg-fried me-2"></i> Kelola Menu Makanan
                </a>
                <a class="nav-link " href="anggaran">
                    <i class="bi bi-wallet2 me-2"></i> Kelola Anggaran
                </a>
            </nav>

            <small class="text-uppercase text-muted px-4 d-block mt-4 mb-2 fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Pengaturan Akun</small>
            <nav class="nav flex-column">
                <a class="nav-link text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-left me-2"></i> Keluar / Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </nav>
        </div>
    </div>

    <!-- KONTEN UTAMA (SEBELAH KANAN SIDEBAR) -->
    <div class="main-content" id="main-content">
        
        <!-- TOPBAR NAVIGASI ATAS -->
        <div class="topbar d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center">
                <!-- Tombol Hamburger Menu (Hanya muncul di HP) -->
                <button class="btn btn-light d-md-none me-3 border shadow-sm" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0 fw-bold text-dark">Selamat Datang, Admin</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill d-none d-sm-inline">
                    <i class="bi bi-calendar3 me-1"></i> {{ date('d M Y') }}
                </span>
            </div>
        </div>

        <!-- NOTIFIKASI SUKSES / ALERTS -->
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        <!-- SEKSI RINGKASAN STATISTIK (WIDGETS) -->
        <div class="row g-4 mb-4">
            <!-- Widget 1: Total Menu makanan -->
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="card stat-card bg-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted d-block mb-1 fw-medium" style="font-size: 0.9rem;">Total Menu Aktif</span>
                            <h2 class="fw-bold mb-0 text-dark">{{ $menus->count() ?? 0 }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                            <i class="bi bi-egg-fried fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Widget 2: Total Pengeluaran Anggaran -->
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="card stat-card bg-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted d-block mb-1 fw-medium" style="font-size: 0.9rem;">Total Anggaran Terpakai</span>
                            <h2 class="fw-bold mb-0 text-success" style="font-size: 1.7rem;">
                                Rp {{ number_format($anggarans->sum('total_harga') ?? 0, 0, ',', '.') }}
                            </h2>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                            <i class="bi bi-cash-stack fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Widget 3: Kuota Penerima Porsi Siswa -->
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="card stat-card bg-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted d-block mb-1 fw-medium" style="font-size: 0.9rem;">Total Porsi Terdistribusi</span>
                            <h2 class="fw-bold mb-0 text-warning">
                                {{ number_format($anggarans->sum('jumlah_siswa') ?? 0, 0, ',', '.') }} <span style="font-size: 1rem; font-weight: normal;" class="text-muted">Porsi</span>
                            </h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                            <i class="bi bi-people fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SEKSI BLOK AREA AKTIVITAS MONITORING -->
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header bg-white border-bottom py-3" style="border-top-left-radius: 15px; border-top-right-radius: 15px;">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-activity text-primary me-2"></i>Aktivitas Ringkasan Program</h6>
            </div>
            <div class="card-body p-4">
                <div class="p-3 bg-light rounded-3 border mb-3">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-info-circle-fill text-primary me-2"></i>Panduan Cepat Admin:</h6>
                    <ul class="text-secondary mb-0 ps-3" style="font-size: 0.9rem; line-height: 1.6;">
                        <li>Untuk memperbarui atau menambah variasi menu harian sekolah, masuk ke halaman <strong>Kelola Menu Makanan</strong>.</li>
                        <li>Untuk mencatat laporan transaksi dana bulanan, kuota porsi, atau merubah sumber dana penunjang, silakan menuju halaman <strong>Kelola Anggaran</strong>.</li>
                        <li>Sistem ini mendukung transparansi penuh, seluruh perubahan data di panel admin ini akan langsung memengaruhi bagan informasi pada halaman utama publik secara <em>real-time</em>.</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

    <!-- SCRIPT UTAMA UNTUK MENANGGULANGI SHIFT SIDEBAR DI HP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('active');
            document.getElementById('main-content').classList.toggle('active');
        });
    </script>
</body>
</html>