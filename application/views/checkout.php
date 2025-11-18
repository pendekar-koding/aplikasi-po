<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - AlpayMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px);">
        <div class="container">
            <a class="navbar-brand text-white" href="<?= base_url() ?>">
                <i class="bi bi-cart-check-fill me-2"></i>AlpayMart
            </a>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg" style="border-radius: 15px;">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="bi bi-credit-card me-2"></i>Checkout Pesanan</h4>
                    </div>
                    <div class="card-body p-4">
                        <!-- Order Summary -->
                        <div class="mb-4">
                            <h6 class="mb-3">Ringkasan Pesanan:</h6>
                            <?php 
                            $grouped_cart = array();
                            foreach ($cart as $item) {
                                $grouped_cart[$item['toko_nama']][] = $item;
                            }
                            ?>
                            
                            <?php foreach ($grouped_cart as $toko_nama => $items): ?>
                            <div class="border rounded p-3 mb-3">
                                <h6 class="text-primary mb-2">
                                    <i class="bi bi-shop me-2"></i><?= htmlspecialchars($toko_nama) ?>
                                </h6>
                                <?php foreach ($items as $item): ?>
                                <div class="d-flex justify-content-between small">
                                    <span><?= htmlspecialchars($item['produk_nama']) ?> - <?= htmlspecialchars($item['varian_nama']) ?> (<?= $item['jumlah'] ?>x)</span>
                                    <span>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endforeach; ?>
                            
                            <div class="border-top pt-3">
                                <?php 
                                $total_donasi = 0;
                                foreach ($cart as $item) {
                                    if (isset($item['donasi'])) {
                                        $total_donasi += $item['donasi'] * $item['jumlah'];
                                    }
                                }
                                ?>
                                <?php if ($total_donasi > 0): ?>
                                <div class="d-flex justify-content-between text-muted small mb-2">
                                    <span><i class="bi bi-heart me-1"></i>Total Donasi:</span>
                                    <span>Rp <?= number_format($total_donasi, 0, ',', '.') ?></span>
                                </div>
                                <?php endif; ?>
                                <div class="d-flex justify-content-between">
                                    <h5>Total Pembayaran:</h5>
                                    <h5 class="text-success">Rp <?= number_format($total, 0, ',', '.') ?></h5>
                                </div>
                            </div>
                        </div>

                        <!-- Customer Form -->
                        <?= form_open('cart/checkout') ?>
                            <h6 class="mb-3">Data Pemesan:</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama lengkap">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Nomor HP/WhatsApp</label>
                                    <input type="tel" name="no_hp" class="form-control" required placeholder="08xxxxxxxxxx">
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="<?= base_url('cart/view') ?>" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Kembali
                                </a>
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="bi bi-credit-card me-2"></i>Lanjut ke Pembayaran
                                </button>
                            </div>
                        <?= form_close() ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>