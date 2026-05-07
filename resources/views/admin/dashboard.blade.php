<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SMPN 1 Sumenep</title>
    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background: linear-gradient(90deg, #0d6efd 0%, #0049b8 100%) !important; }
        .card { border: none; border-radius: 15px; transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); }
        .table-container { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .btn-add { border-radius: 10px; padding: 8px 20px; font-weight: 600; }
        .badge-kalori { background-color: #e3f2fd; color: #0d6efd; font-weight: 600; padding: 5px 12px; border-radius: 8px; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-shield-check me-2"></i>Admin MBG Sumenep
            </a>
            
            <!-- FORM LOGOUT (SUDAH DIPERBAIKI) -->
            <form action="{{ route('logout') }}" method="POST" class="ms-auto">
                @csrf
                <button type="submit" class="btn btn-light btn-sm text-primary fw-bold px-3 shadow-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        </div>
    </nav>

    <div class="container my-5">
        <!-- Notifikasi -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-4">
            <!-- HEADER INFO -->
            <div class="col-12 mb-2">
                <h3 class="fw-bold text-dark">Selamat Datang, Admin! 👋</h3>
                <p class="text-secondary">Kelola data menu dan anggaran Makan Bergizi Gratis hari ini.</p>
            </div>

            <!-- TABEL MENU -->
            <div class="col-12">
                <div class="table-container shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0 text-primary"><i class="bi bi-egg-fried me-2"></i>Daftar Menu Makanan</h5>
                        <button class="btn btn-primary btn-add shadow-sm" data-bs-toggle="modal" data-bs-target="#modalMenu">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Menu
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="py-3">No</th>
                                    <th class="py-3">Nama Menu</th>
                                    <th class="py-3 text-center">Kalori</th>
                                    <th class="py-3">Harga Satuan</th>
                                    <th class="py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($menus as $index => $m)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="fw-bold">{{ $m->nama_menu }}</td>
                                    <td class="text-center"><span class="badge-kalori">{{ $m->kalori }} kkal</span></td>
                                    <td class="fw-bold text-success">Rp {{ number_format($m->harga, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-warning me-1"><i class="bi bi-pencil-square"></i></button>
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center py-4 text-muted italic">Belum ada data menu tersedia.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TABEL ANGGARAN -->
            <div class="col-12 mt-4">
                <div class="table-container shadow-sm border-top border-success border-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0 text-success"><i class="bi bi-wallet2 me-2"></i>Laporan Anggaran</h5>
                        <button class="btn btn-success btn-add shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAnggaran">
                            <i class="bi bi-plus-lg me-1"></i> Input Anggaran
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal Laporan</th>
                                    <th>Total Dana</th>
                                    <th>Sumber Anggaran</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($anggarans as $index => $a)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ \Carbon\Carbon::parse($a->tanggal)->format('d M Y') }}</td>
                                    <td class="fw-bold text-primary">Rp {{ number_format($a->total_anggaran, 0, ',', '.') }}</td>
                                    <td><span class="badge bg-secondary">{{ $a->sumber_dana }}</span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center py-4 text-muted">Data anggaran masih kosong.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL MENU -->
    <div class="modal fade" id="modalMenu" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('menu.store') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-primary text-white border-0">
                        <h5 class="modal-title fw-bold">Tambah Menu Baru</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-600">Nama Menu</label>
                            <input type="text" name="nama_menu" class="form-control" placeholder="Contoh: Nasi Kuning Sehat" required>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">Kalori (kkal)</label>
                                <input type="number" name="kalori" class="form-control" placeholder="450" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control" placeholder="15000" required>
                            </div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="2" placeholder="Detail menu..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL ANGGARAN -->
    <div class="modal fade" id="modalAnggaran" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('anggaran.store') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-success text-white border-0">
                        <h5 class="modal-title fw-bold">Tambah Laporan Anggaran</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Transaksi</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Total Dana (Rp)</label>
                            <input type="number" name="total_anggaran" class="form-control" placeholder="5000000" required>
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Sumber Dana</label>
                            <select name="sumber_dana" class="form-select">
                                <option value="BOS">Dana BOS</option>
                                <option value="Pusat">Pemerintah Pusat</option>
                                <option value="Lainnya">Sumbangan/Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold shadow-sm">Simpan Anggaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>