<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PreOrder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #dc2626 0%, #fecaca 50%, #ffffff 100%); min-height: 100vh; }
        .hero-section { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border-radius: 20px; margin-bottom: 2rem; }
        .dashboard-card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .status-badge { padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-dibayar { background: #dbeafe; color: #1e40af; }
        .status-dikonfirmasi { background: #d1fae5; color: #065f46; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: rgba(220, 38, 38, 0.95); backdrop-filter: blur(10px); box-shadow: 0 2px 10px rgba(220, 38, 38, 0.3);">
        <div class="container">
            <a class="navbar-brand text-white" href="<?= base_url('admin/dashboard') ?>">
                <i class="bi bi-shield-check me-2"></i>Admin Dashboard
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white" href="<?= base_url('toko/logout') ?>">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <!-- Welcome Header -->
        <div class="hero-section text-white text-center p-4 mb-4">
            <h2 class="fw-bold mb-2">👨‍💼 Dashboard Administrator</h2>
            <p class="mb-0">Kelola seluruh sistem dan lihat laporan</p>
            
            <!-- PO Status Toggle -->
            <div class="mt-3">
                <?php if ($po_status == 'open'): ?>
                    <span class="badge bg-success fs-6 me-2">Pre-Order BUKA</span>
                    <a href="<?= base_url('admin/toggle_po') ?>" class="btn btn-warning btn-sm">
                        <i class="bi bi-lock me-1"></i>Tutup PO
                    </a>
                <?php else: ?>
                    <span class="badge bg-danger fs-6 me-2">Pre-Order TUTUP</span>
                    <a href="<?= base_url('admin/toggle_po') ?>" class="btn btn-success btn-sm">
                        <i class="bi bi-unlock me-1"></i>Buka PO
                    </a>
                <?php endif; ?>
            </div>
            
            <!-- Batch Date Setting -->
            <div class="mt-3">
                <form method="POST" action="<?= base_url('admin/set_batch_date') ?>" class="d-inline-flex align-items-center gap-2">
                    <label class="text-white mb-0">Tanggal Pengambilan:</label>
                    <input type="date" name="batch_date" class="form-control form-control-sm" style="width: auto;" value="<?= $current_batch ?>" required>
                    <button type="submit" class="btn btn-light btn-sm">
                        <i class="bi bi-calendar-check me-1"></i>Set
                    </button>
                </form>
                <?php if ($current_batch): ?>
                    <small class="text-white d-block mt-1">Batch saat ini: <?= date('d/m/Y', strtotime($current_batch)) ?></small>
                <?php endif; ?>
            </div>
            
            <!-- WhatsApp Contact Setting -->
            <div class="mt-3">
                <form method="POST" action="<?= base_url('admin/set_contact') ?>" class="d-inline-flex align-items-center gap-2">
                    <label class="text-white mb-0">WhatsApp Admin:</label>
                    <input type="text" name="admin_whatsapp" class="form-control form-control-sm" style="width: auto;" 
                           value="<?= $admin_whatsapp ?>" placeholder="08123456789" required>
                    <button type="submit" class="btn btn-light btn-sm">
                        <i class="bi bi-whatsapp me-1"></i>Set
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Flash Messages -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i><?= $this->session->flashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card dashboard-card text-center">
                    <div class="card-body">
                        <i class="bi bi-shop text-primary" style="font-size: 2rem;"></i>
                        <h3 class="mt-2"><?= $total_toko ?></h3>
                        <p class="text-muted">Total Toko</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card dashboard-card text-center">
                    <div class="card-body">
                        <i class="bi bi-box-seam text-success" style="font-size: 2rem;"></i>
                        <h3 class="mt-2"><?= $total_produk ?></h3>
                        <p class="text-muted">Total Produk</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card dashboard-card text-center">
                    <div class="card-body">
                        <i class="bi bi-receipt text-warning" style="font-size: 2rem;"></i>
                        <h3 class="mt-2"><?= $total_pesanan ?></h3>
                        <p class="text-muted">Total Pesanan</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders Section -->
        <div class="card dashboard-card">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <h5 class="mb-0"><i class="bi bi-receipt me-2"></i>Semua Pesanan</h5>
                        <?php if ($filter_batch): ?>
                            <small>Filter: <?= date('d/m/Y', strtotime($filter_batch)) ?></small>
                        <?php endif; ?>
                    </div>
                    <div>
                        <a href="<?= base_url('admin/settings') ?>" class="btn btn-secondary btn-sm me-2">
                            <i class="bi bi-gear me-1"></i>Pengaturan
                        </a>
                        <a href="<?= base_url('admin/users') ?>" class="btn btn-info btn-sm me-2">
                            <i class="bi bi-people me-1"></i>Kelola Users
                        </a>
                        <a href="<?= base_url('register/toko') ?>" class="btn btn-warning btn-sm me-2">
                            <i class="bi bi-plus-circle me-1"></i>Daftar Toko
                        </a>
                        <a href="<?= base_url('export/excel') ?>" class="btn btn-light btn-sm">
                            <i class="bi bi-download me-1"></i>Export CSV
                        </a>
                    </div>
                </div>
                <!-- Batch Filter -->
                <form method="GET" class="d-flex align-items-center gap-2">
                    <label class="text-white mb-0 small">Filter Batch:</label>
                    <select name="batch_date" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                        <option value="">Semua Batch</option>
                        <?php foreach ($batch_dates as $batch): ?>
                            <option value="<?= $batch['batch_date'] ?>" <?= ($filter_batch == $batch['batch_date']) ? 'selected' : '' ?>>
                                <?= date('d/m/Y', strtotime($batch['batch_date'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($filter_batch): ?>
                        <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-x"></i>
                        </a>
                    <?php endif; ?>
                </form>
            </div>
            <div class="card-body">
                <?php if (empty($pesanan)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-receipt text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3">Belum ada pesanan</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Customer</th>
                                    <th>No HP</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pesanan as $p): ?>
                                <tr>
                                    <td>#<?= str_pad($p['id'], 6, '0', STR_PAD_LEFT) ?></td>
                                    <td><?= htmlspecialchars($p['nama_customer']) ?></td>
                                    <td><?= htmlspecialchars($p['no_hp']) ?></td>
                                    <td>Rp <?= number_format($p['total_harga'], 0, ',', '.') ?></td>
                                    <td><span class="status-badge status-<?= $p['status'] ?>"><?= ucfirst($p['status']) ?></span></td>
                                    <td><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
                                    <td>
                                        <a href="<?= base_url('admin/detail_pesanan/'.$p['id']) ?>" class="btn btn-info btn-sm">
                                            <i class="bi bi-eye me-1"></i>Detail
                                        </a>
                                        <?php if ($p['status'] == 'pending'): ?>
                                            <a href="<?= base_url('admin/confirm_payment/'.$p['id']) ?>" 
                                               class="btn btn-success btn-sm" 
                                               onclick="return confirm('Konfirmasi pembayaran pesanan ini?')">
                                                <i class="bi bi-check-circle me-1"></i>Konfirmasi
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>