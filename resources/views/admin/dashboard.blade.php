<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SMPN 1 Sumenep</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background: linear-gradient(90deg, #0d6efd 0%, #0049b8 100%) !important; }
        .card { border: none; border-radius: 15px; transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); }
        .table-container { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .btn-add { border-radius: 10px; padding: 8px 20px; font-weight: 600; }
        
        /* Badge Nutrisi */
        .badge-nutrisi { font-weight: 600; padding: 5px 10px; border-radius: 8px; font-size: 0.8rem; display: inline-block; }
        .badge-kalori { background-color: #e3f2fd; color: #0d6efd; }
        .badge-protein { background-color: #e8f5e9; color: #2e7d32; }
        .badge-karbo { background-color: #fff8e1; color: #f57f17; }
        .badge-lemak { background-color: #ffebee; color: #c62828; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-shield-check me-2"></i>Admin MBG Sumenep
            </a>
            
            <form action="{{ route('logout') }}" method="POST" class="ms-auto">
                @csrf
                <button type="submit" class="btn btn-light btn-sm text-primary fw-bold px-3 shadow-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        </div>
    </nav>

    <div class="container my-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-12 mb-2">
                <h3 class="fw-bold text-dark">Selamat Datang, Admin! 👋</h3>
                <p class="text-secondary">Kelola data menu dan anggaran Makan Bergizi Gratis hari ini.</p>
            </div>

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
                                    <th class="py-3 text-center">Kandungan Nutrisi</th>
                                    <th class="py-3 text-center">Harga Porsi</th>
                                    <th class="py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($menus as $index => $m)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="fw-bold text-dark">{{ $m->nama_menu }}</td>
                                    <td class="text-center">
                                        <div class="d-flex flex-wrap gap-1 justify-content-center">
                                            <span class="badge-nutrisi badge-kalori">{{ $m->kalori }} kkal</span>
                                            <span class="badge-nutrisi badge-protein">{{ $m->protein ?? '0' }}g Prot</span>
                                            <span class="badge-nutrisi badge-karbo">{{ $m->karbohidrat ?? '0' }}g Karbo</span>
                                            <span class="badge-nutrisi badge-lemak">{{ $m->lemak ?? '0' }}g Lemak</span>
                                        </div>
                                    </td>
                                    <td class="text-center fw-bold text-success">
                                        Rp {{ number_format($m->harga ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-warning me-1" data-bs-toggle="modal" data-bs-target="#modalEditMenu{{ $m->id }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        
                                        <form action="{{ route('menu.destroy', $m->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                        <div class="modal fade" id="modalEditMenu{{ $m->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow text-start">
                                                    <form action="{{ route('menu.update', $m->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-header bg-warning text-dark border-0">
                                                            <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Menu</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body p-4">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-semibold">Nama Menu</label>
                                                                <input type="text" name="nama_menu" class="form-control" value="{{ $m->nama_menu }}" required>
                                                            </div>
                                                            
                                                            <div class="row mb-3">
                                                                <div class="col-3">
                                                                    <label class="form-label text-xs fw-semibold">Kalori (kkal)</label>
                                                                    <input type="number" name="kalori" class="form-control px-2" value="{{ $m->kalori }}" required>
                                                                </div>
                                                                <div class="col-3">
                                                                    <label class="form-label text-xs fw-semibold">Protein (g)</label>
                                                                    <input type="number" step="0.1" name="protein" class="form-control px-2" value="{{ $m->protein ?? '0' }}" required>
                                                                </div>
                                                                <div class="col-3">
                                                                    <label class="form-label text-xs fw-semibold">Karbo (g)</label>
                                                                    <input type="number" step="0.1" name="karbohidrat" class="form-control px-2" value="{{ $m->karbohidrat ?? '0' }}" required>
                                                                </div>
                                                                <div class="col-3">
                                                                    <label class="form-label text-xs fw-semibold">Lemak (g)</label>
                                                                    <input type="number" step="0.1" name="lemak" class="form-control px-2" value="{{ $m->lemak ?? '0' }}" required>
                                                                </div>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label fw-semibold">Harga Porsi (Rp)</label>
                                                                <input type="number" name="harga" class="form-control" value="{{ $m->harga ?? 0 }}" min="0" required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer border-0 p-4 pt-0">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-warning fw-bold shadow-sm">Simpan Perubahan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data menu tersedia.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-12 mt-4">
                <div class="table-container shadow-sm border-top border-success border-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0 text-success"><i class="bi bi-wallet2 me-2"></i>Laporan Pembelanjaan Anggaran</h5>
                        <button class="btn btn-success btn-add shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAnggaran">
                            <i class="bi bi-plus-lg me-1"></i> Input Anggaran Baru
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Menu Terpilih</th>
                                    <th class="text-center">Jumlah Siswa</th>
                                    <th class="text-end">Total Harga</th>
                                    <th>Sumber Dana</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($anggarans as $index => $a)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ \Carbon\Carbon::parse($a->tanggal)->format('d M Y') }}</td>
                                    <td class="fw-bold text-dark">
                                        {{ $a->menu->nama_menu ?? 'Menu Terhapus' }}
                                    </td>
                                    <td class="text-center">{{ number_format($a->jumlah_siswa) }} Anak</td>
                                    <td class="text-end fw-bold text-success">
                                        Rp {{ number_format($a->total_harga, 0, ',', '.') }}
                                    </td>
                                    <td><span class="badge bg-secondary">{{ $a->sumber_dana }}</span></td>
                                    <td class="text-center">
                                        <form action="{{ route('anggaran.destroy', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus laporan anggaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="7" class="text-center py-4 text-muted">Data pembelanjaan anggaran masih kosong.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
                            <label class="form-label fw-semibold">Nama Menu</label>
                            <input type="text" name="nama_menu" class="form-control" placeholder="Contoh: Nasi Kuning Sehat" required>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-3">
                                <label class="form-label text-xs fw-semibold">Kalori (kkal)</label>
                                <input type="number" name="kalori" class="form-control px-2" placeholder="450" required>
                            </div>
                            <div class="col-3">
                                <label class="form-label text-xs fw-semibold">Protein (g)</label>
                                <input type="number" step="0.1" name="protein" class="form-control px-2" placeholder="12.5" required>
                            </div>
                            <div class="col-3">
                                <label class="form-label text-xs fw-semibold">Karbo (g)</label>
                                <input type="number" step="0.1" name="karbohidrat" class="form-control px-2" placeholder="45.0" required>
                            </div>
                            <div class="col-3">
                                <label class="form-label text-xs fw-semibold">Lemak (g)</label>
                                <input type="number" step="0.1" name="lemak" class="form-control px-2" placeholder="10.0" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Harga Porsi (Rp)</label>
                            <input type="number" name="harga" class="form-control" placeholder="Contoh: 15000" min="0" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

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
                            <label class="form-label fw-semibold">Tanggal Transaksi</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pilih Menu Makanan</label>
                            <select name="menu_id" id="menuSelect" class="form-select" required>
                                <option value="" disabled selected>-- Pilih Menu --</option>
                                @foreach($menus as $m)
                                    <option value="{{ $m->id }}" data-harga="{{ $m->harga }}">{{ $m->nama_menu }} (Rp {{ number_format($m->harga, 0, ',', '.') }}/porsi)</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="form-label fw-semibold">Jumlah Siswa</label>
                                <input type="number" name="jumlah_siswa" id="jumlahSiswa" class="form-control" placeholder="Contoh: 350" min="1" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Total Harga Estimasi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light fw-bold text-success">Rp</span>
                                    <input type="text" id="totalHargaTampil" class="form-control fw-bold text-success bg-light" readonly placeholder="0">
                                </div>
                                <input type="hidden" name="total_harga" id="totalHargaAsli">
                            </div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Sumber Dana</label>
                            <select name="sumber_dana" class="form-select" required>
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

    <script>
        const menuSelect = document.getElementById('menuSelect');
        const jumlahSiswa = document.getElementById('jumlahSiswa');
        const totalHargaTampil = document.getElementById('totalHargaTampil');
        const totalHargaAsli = document.getElementById('totalHargaAsli');

        function hitungTotal() {
            const selectedOption = menuSelect.options[menuSelect.selectedIndex];
            const harga = selectedOption ? parseFloat(selectedOption.getAttribute('data-harga')) : 0;
            const jumlah = parseFloat(jumlahSiswa.value) || 0;
            
            const total = harga * jumlah;

            // Format ke Rupiah di UI
            totalHargaTampil.value = total.toLocaleString('id-ID');
            // Nilai asli angka bersih disimpan ke input hidden untuk dikirim ke DB
            totalHargaAsli.value = total;
        }

        menuSelect.addEventListener('change', hitungTotal);
        jumlahSiswa.addEventListener('input', hitungTotal);
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>