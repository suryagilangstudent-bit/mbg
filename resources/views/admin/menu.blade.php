<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu Makanan - MBG Monitoring</title>
    <!-- Bootstrap & Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { 
            background-color: #f8f9fa; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        /* Struktur Sidebar */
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

        /* Konten Utama */
        .main-content {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
            transition: all 0.3s;
        }

        .topbar {
            background-color: #fff;
            padding: 15px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
        }

        .form-control, .form-select {
            border-radius: 8px;
            padding: 10px 15px;
        }

        @media (max-width: 768px) {
            .sidebar { margin-left: -260px; }
            .sidebar.active { margin-left: 0; }
            .main-content { margin-left: 0; padding: 15px; }
            .main-content.active { margin-left: 260px; }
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
                <a class="nav-link" href="dashboard">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
                <a class="nav-link active" href="menu">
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

    <!-- KONTEN UTAMA (KANAN) -->
    <div class="main-content" id="main-content">
        
        <!-- TOPBAR -->
        <div class="topbar d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center">
                <button class="btn btn-light d-md-none me-3 border shadow-sm" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0 fw-bold text-dark">Manajemen Menu Harian</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill">
                    <i class="bi bi-calendar3 me-1"></i> {{ date('d M Y') }}
                </span>
            </div>
        </div>

        <!-- NOTIFIKASI SUKSES -->
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        <!-- CARD UTAMA KELOLA DATA -->
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-body p-4">
                
                <!-- Aksi Tambah & Cari -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                    <button type="button" class="btn btn-primary px-4 py-2 fw-semibold rounded-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahMenu">
                        <i class="bi bi-plus-lg me-2"></i> Tambah Menu Baru
                    </button>
                    <div style="max-width: 300px; width: 100%;">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control border-start-0" placeholder="Cari menu makanan...">
                        </div>
                    </div>
                </div>
                
                <!-- Tabel CRUD Data -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle border-top">
                        <thead class="table-light text-secondary">
                            <tr>
                                <th width="5%" class="py-3 ps-3">No</th>
                                <th width="25%" class="py-3">Nama Menu</th>
                                <th width="35%" class="py-3">Kandungan Nutrisi</th>
                                <th width="15%" class="py-3">Harga Porsi</th>
                                <th width="20%" class="py-3 text-center pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($menus as $index => $menu)
                            <tr>
                                <td class="fw-semibold text-secondary ps-3">{{ $index + 1 }}</td>
                                <td>
                                    <span class="fw-bold text-dark d-block">{{ $menu->nama_menu }}</span>
                                    <small class="text-muted" style="font-size: 0.75rem;">ID: MNU-{{ str_pad($menu->id, 4, '0', STR_PAD_LEFT) }}</small>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-20 px-2 py-1" style="font-size: 0.75rem;">
                                            <i class="bi bi-lightning-charge-fill text-warning"></i> {{ $menu->kalori }} kkal
                                        </span>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-20 px-2 py-1" style="font-size: 0.75rem;">
                                            {{ $menu->protein ?? '0' }}g Prot
                                        </span>
                                        <span class="badge bg-warning bg-opacity-10 text-dark border border-warning border-opacity-20 px-2 py-1" style="font-size: 0.75rem;">
                                            {{ $menu->karbohidrat ?? '0' }}g Karbo
                                        </span>
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-20 px-2 py-1" style="font-size: 0.75rem;">
                                            {{ $menu->lemak ?? '0' }}g Lemak
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-bold text-success">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                                </td>
                                <td class="text-center pe-3">
                                    <div class="d-flex justify-content-center gap-2">
                                        <!-- Tombol Edit Pemicu Modal -->
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-warning px-3 rounded-2 d-flex align-items-center gap-1 btn-edit"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalEditMenu"
                                                data-id="{{ $menu->id }}"
                                                data-nama="{{ $menu->nama_menu }}"
                                                data-kalori="{{ $menu->kalori }}"
                                                data-protein="{{ $menu->protein }}"
                                                data-karbohidrat="{{ $menu->karbohidrat }}"
                                                data-lemak="{{ $menu->lemak }}"
                                                data-harga="{{ $menu->harga }}">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>
                                        
                                        <!-- Form Hapus -->
                                        <form action="{{ route('menu.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?')" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-2 d-flex align-items-center gap-1">
                                                <i class="bi bi-trash3"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="bi bi-egg-fried display-6 d-block mb-3 text-secondary opacity-50"></i>
                                    <p class="mb-0 fw-medium">Belum ada data menu makanan.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH MENU -->
    <div class="modal fade" id="modalTambahMenu" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 15px;">
                <div class="modal-header bg-primary text-white" style="border-top-left-radius: 15px; border-top-right-radius: 15px;">
                    <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Menu Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-shadow="none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('menu.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Menu</label>
                            <input type="text" name="nama_menu" class="form-control" required placeholder="Contoh: Nasi Ayam Rica-Rica + Susu">
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Energi (Kalori)</label>
                                <div class="input-group">
                                    <input type="number" name="kalori" class="form-control" required placeholder="0">
                                    <span class="input-group-text bg-light text-muted">kkal</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Protein</label>
                                <div class="input-group">
                                    <input type="number" name="protein" class="form-control" required placeholder="0">
                                    <span class="input-group-text bg-light text-muted">gr</span>
                                </div>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Karbohidrat</label>
                                <div class="input-group">
                                    <input type="number" name="karbohidrat" class="form-control" required placeholder="0">
                                    <span class="input-group-text bg-light text-muted">gr</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Lemak</label>
                                <div class="input-group">
                                    <input type="number" name="lemak" class="form-control" required placeholder="0">
                                    <span class="input-group-text bg-light text-muted">gr</span>
                                </div>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold">Harga Per Porsi</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold text-secondary">Rp</span>
                                <input type="number" name="harga" class="form-control" required placeholder="Contoh: 15000">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light p-3 border-top-0" style="border-bottom-left-radius: 15px; border-bottom-right-radius: 15px;">
                        <button type="button" class="btn btn-secondary px-3 rounded-2" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4 rounded-2 fw-semibold">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT MENU -->
    <div class="modal fade" id="modalEditMenu" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 15px;">
                <div class="modal-header bg-warning text-dark" style="border-top-left-radius: 15px; border-top-right-radius: 15px;">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Ubah Data Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formEditMenu" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Menu</label>
                            <input type="text" name="nama_menu" id="edit_nama" class="form-control" required>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Energi (Kalori)</label>
                                <div class="input-group">
                                    <input type="number" name="kalori" id="edit_kalori" class="form-control" required>
                                    <span class="input-group-text bg-light text-muted">kkal</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Protein</label>
                                <div class="input-group">
                                    <input type="number" name="protein" id="edit_protein" class="form-control" required>
                                    <span class="input-group-text bg-light text-muted">gr</span>
                                </div>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Karbohidrat</label>
                                <div class="input-group">
                                    <input type="number" name="karbohidrat" id="edit_karbohidrat" class="form-control" required>
                                    <span class="input-group-text bg-light text-muted">gr</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Lemak</label>
                                <div class="input-group">
                                    <input type="number" name="lemak" id="edit_lemak" class="form-control" required>
                                    <span class="input-group-text bg-light text-muted">gr</span>
                                </div>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold">Harga Per Porsi</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold text-secondary">Rp</span>
                                <input type="number" name="harga" id="edit_harga" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light p-3 border-top-0" style="border-bottom-left-radius: 15px; border-bottom-right-radius: 15px;">
                        <button type="button" class="btn btn-secondary px-3 rounded-2" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning px-4 rounded-2 fw-semibold">Update Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle Sidebar Mobile
        document.getElementById('sidebarToggle').addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('active');
            document.getElementById('main-content').classList.toggle('active');
        });

        // JavaScript Otomatis Lempar Data dari Tabel ke Modal Edit
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                
                // Set form action route URL Laravel secara dinamis
                document.getElementById('formEditMenu').action = `/menu/${id}`;
                
                // Set data-data ke dalam input modal edit
                document.getElementById('edit_nama').value = this.getAttribute('data-nama');
                document.getElementById('edit_kalori').value = this.getAttribute('data-kalori');
                document.getElementById('edit_protein').value = this.getAttribute('data-protein');
                document.getElementById('edit_karbohidrat').value = this.getAttribute('data-karbohidrat');
                document.getElementById('edit_lemak').value = this.getAttribute('data-lemak');
                document.getElementById('edit_harga').value = this.getAttribute('data-harga');
            });
        });
    </script>
</body>
</html>