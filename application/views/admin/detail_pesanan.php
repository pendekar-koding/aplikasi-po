<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #dc2626 0%, #fecaca 50%, #ffffff 100%); min-height: 100vh; }
        .dashboard-card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .status-badge { padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-dibayar { background: #dbeafe; color: #1e40af; }
        .status-dikonfirmasi { background: #d1fae5; color: #065f46; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: rgba(220, 38, 38, 0.95); backdrop-filter: blur(10px);">
        <div class="container">
            <a class="navbar-brand text-white" href="<?= base_url('admin/dashboard') ?>">
                <i class="bi bi-shield-check me-2"></i>Admin Dashboard
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white" href="<?= base_url('admin/dashboard') ?>">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <div class="card dashboard-card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-receipt me-2"></i>Detail Pesanan #<?= str_pad($pesanan['id'], 6, '0', STR_PAD_LEFT) ?></h5>
            </div>
            <div class="card-body">
                <!-- Order Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Informasi Customer</h6>
                        <p class="mb-1"><strong>Nama:</strong> <?= htmlspecialchars($pesanan['nama_customer']) ?></p>
                        <p class="mb-1"><strong>No HP:</strong> <?= htmlspecialchars($pesanan['no_hp']) ?></p>
                        <p class="mb-1"><strong>Total:</strong> Rp <?= number_format($pesanan['total_harga'], 0, ',', '.') ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Status & Tanggal</h6>
                        <p class="mb-1"><strong>Status:</strong> <span class="status-badge status-<?= $pesanan['status'] ?>"><?= ucfirst($pesanan['status']) ?></span></p>
                        <p class="mb-1"><strong>Tanggal Pesan:</strong> <?= date('d/m/Y H:i', strtotime($pesanan['created_at'])) ?></p>
                        <?php if ($pesanan['batch_date']): ?>
                            <p class="mb-1"><strong>Tanggal Ambil:</strong> <?= date('d/m/Y', strtotime($pesanan['batch_date'])) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Order Items -->
                <h6>Detail Item Pesanan</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Toko</th>
                                <th>Produk</th>
                                <th>Varian</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($detail_items as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['toko_nama']) ?></td>
                                <td><?= htmlspecialchars($item['produk_nama']) ?></td>
                                <td><?= htmlspecialchars($item['varian_nama']) ?></td>
                                <td><?= $item['jumlah'] ?></td>
                                <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.') ?></td>
                                <td><?= !empty($item['catatan']) ? htmlspecialchars($item['catatan']) : '-' ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Actions -->
                <div class="mt-4">
                    <?php if ($pesanan['status'] == 'pending'): ?>
                        <a href="<?= base_url('admin/confirm_payment/'.$pesanan['id']) ?>" 
                           class="btn btn-success" 
                           onclick="return confirm('Konfirmasi pembayaran pesanan ini?')">
                            <i class="bi bi-check-circle me-2"></i>Konfirmasi Pembayaran
                        </a>
                    <?php endif; ?>
                    <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>