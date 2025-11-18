<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Toko - PreOrder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #dc2626 0%, #fecaca 50%, #ffffff 100%); min-height: 100vh; }
        .hero-section { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border-radius: 20px; margin-bottom: 2rem; }
        .dashboard-card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .status-badge { padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .status-pending { background: #fef3c7; color: #92400e; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: rgba(220, 38, 38, 0.95); backdrop-filter: blur(10px); box-shadow: 0 2px 10px rgba(220, 38, 38, 0.3);">
        <div class="container">
            <a class="navbar-brand text-white" href="<?= base_url('toko/dashboard') ?>">
                <i class="bi bi-shop me-2"></i><?= htmlspecialchars($this->session->userdata('toko_nama')) ?>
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
            <h2 class="fw-bold mb-2">🏪 Dashboard Toko</h2>
            <p class="mb-0">Kelola produk dan lihat pesanan masuk</p>
            
            <!-- Toko Status Toggle -->
            <div class="mt-3">
                <?php if ($toko_status == 'buka'): ?>
                    <span class="badge bg-success fs-6 me-2">Toko BUKA</span>
                    <a href="<?= base_url('toko/toggle_status') ?>" class="btn btn-warning btn-sm">
                        <i class="bi bi-lock me-1"></i>Tutup Toko
                    </a>
                <?php else: ?>
                    <span class="badge bg-danger fs-6 me-2">Toko TUTUP</span>
                    <a href="<?= base_url('toko/toggle_status') ?>" class="btn btn-success btn-sm">
                        <i class="bi bi-unlock me-1"></i>Buka Toko
                    </a>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Flash Message -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Products Section -->
            <div class="col-lg-6">
                <div class="card dashboard-card h-100">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i>Produk Saya</h5>
                        <a href="<?= base_url('toko/tambah_produk') ?>" class="btn btn-light btn-sm">
                            <i class="bi bi-plus-lg me-1"></i>Tambah
                        </a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($produk)): ?>
                            <div class="text-center py-5">
                                <i class="bi bi-box text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3">Belum ada produk</p>
                                <a href="<?= base_url('toko/tambah_produk') ?>" class="btn btn-primary">
                                    <i class="bi bi-plus-lg me-2"></i>Tambah Produk Pertama
                                </a>
                            </div>
                        <?php else: ?>
                            <?php foreach ($produk as $p): ?>
                            <div class="border rounded p-3 mb-3">
                                <h6 class="fw-bold mb-2"><?= htmlspecialchars($p['nama']) ?></h6>
                                <div class="small text-muted">
                                    <?php 
                                    $varian = $this->Produk_model->get_varian($p['id']);
                                    foreach ($varian as $v): 
                                    ?>
                                        <div class="d-flex justify-content-between">
                                            <span>• <?= htmlspecialchars($v['nama']) ?></span>
                                            <span>Rp <?= number_format($v['harga'], 0, ',', '.') ?> (<?= $v['stok'] ?>)</span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Orders Section -->
            <div class="col-lg-6">
                <div class="card dashboard-card h-100">
                    <div class="card-header bg-success text-white">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <h5 class="mb-0"><i class="bi bi-receipt me-2"></i>Pesanan Masuk</h5>
                                <?php if ($filter_batch): ?>
                                    <small>Filter: <?= date('d/m/Y', strtotime($filter_batch)) ?></small>
                                <?php endif; ?>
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
                                <a href="<?= base_url('toko/dashboard') ?>" class="btn btn-outline-light btn-sm">
                                    <i class="bi bi-x"></i>
                                </a>
                            <?php endif; ?>
                        </form>
                    </div>
                    <div class="card-body">
                        <?php if (empty($pesanan)): ?>
                            <div class="text-center py-5">
                                <i class="bi bi-receipt text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3">Belum ada pesanan masuk</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($pesanan as $p): ?>
                            <div class="border rounded p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="fw-bold mb-1">#<?= str_pad($p['id'], 6, '0', STR_PAD_LEFT) ?> - <?= htmlspecialchars($p['nama_customer']) ?></h6>
                                        <div class="small text-muted">
                                            <i class="bi bi-phone me-1"></i><?= htmlspecialchars($p['no_hp']) ?><br>
                                            <i class="bi bi-calendar me-1"></i><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?>
                                        </div>
                                    </div>
                                    <?php 
                                    $phone = preg_replace('/[^0-9]/', '', $p['no_hp']);
                                    if (substr($phone, 0, 1) == '0') {
                                        $phone = '62' . substr($phone, 1);
                                    }
                                    ?>
                                    <a href="https://wa.me/<?= $phone ?>" 
                                       class="btn btn-success btn-sm" target="_blank">
                                        <i class="bi bi-whatsapp me-1"></i>Hubungi
                                    </a>
                                </div>
                                
                                <!-- Order Items -->
                                <?php 
                                $detail_items = $this->Produk_model->get_detail_pesanan_by_pesanan_toko($p['id'], $this->session->userdata('toko_id'));
                                foreach ($detail_items as $detail): 
                                ?>
                                <div class="border-start border-3 border-primary ps-3 mb-2">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <strong><?= htmlspecialchars($detail['produk_nama']) ?> - <?= htmlspecialchars($detail['varian_nama']) ?></strong><br>
                                            <small class="text-muted"><?= $detail['jumlah'] ?>x Rp <?= number_format($detail['harga'], 0, ',', '.') ?></small>
                                        </div>
                                    </div>
                                    <?php if (!empty($detail['catatan'])): ?>
                                    <div class="mt-2">
                                        <small class="text-muted"><i class="bi bi-chat-quote me-1"></i>Catatan: <?= htmlspecialchars($detail['catatan']) ?></small>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>