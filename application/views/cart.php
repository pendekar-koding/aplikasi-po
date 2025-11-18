<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - AlpayMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #dc2626 0%, #fecaca 50%, #ffffff 100%); min-height: 100vh; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: rgba(220, 38, 38, 0.95); backdrop-filter: blur(10px); box-shadow: 0 2px 10px rgba(220, 38, 38, 0.3);">
        <div class="container">
            <a class="navbar-brand text-white" href="<?= base_url() ?>">
                <i class="bi bi-cart-check-fill me-2"></i>AlpayMart
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white" href="<?= base_url() ?>">
                    <i class="bi bi-house me-1"></i>Beranda
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg" style="border-radius: 15px;">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="bi bi-cart me-2"></i>Keranjang Belanja</h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if (empty($cart)): ?>
                            <div class="text-center py-5">
                                <i class="bi bi-cart-x text-muted" style="font-size: 4rem;"></i>
                                <h5 class="mt-3 text-muted">Keranjang Kosong</h5>
                                <p class="text-muted">Silakan pilih produk terlebih dahulu</p>
                                <a href="<?= base_url() ?>" class="btn btn-danger">
                                    <i class="bi bi-shop me-2"></i>Mulai Belanja
                                </a>
                            </div>
                        <?php else: ?>
                            <?php 
                            $grouped_cart = array();
                            foreach ($cart as $index => $item) {
                                $grouped_cart[$item['toko_nama']][] = array_merge($item, array('index' => $index));
                            }
                            ?>
                            
                            <?php foreach ($grouped_cart as $toko_nama => $items): ?>
                            <div class="mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="bi bi-shop me-2"></i><?= htmlspecialchars($toko_nama) ?>
                                </h6>
                                
                                <?php foreach ($items as $item): ?>
                                <div class="border-bottom py-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1"><?= htmlspecialchars($item['produk_nama']) ?></h6>
                                            <small class="text-muted"><?= htmlspecialchars($item['varian_nama']) ?></small>
                                            <div class="mt-1">
                                                <span class="badge bg-secondary"><?= $item['jumlah'] ?>x</span>
                                                <span class="text-muted">@ Rp <?= number_format($item['harga'], 0, ',', '.') ?></span>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="fw-bold">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></div>
                                            <a href="<?= base_url('cart/remove/'.$item['index']) ?>" class="btn btn-outline-danger btn-sm mt-1">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <input type="text" class="form-control form-control-sm" placeholder="Catatan (contoh: level pedas 3, tanpa bawang)" 
                                               onchange="updateCartNote(<?= $item['index'] ?>, this.value)" 
                                               value="<?= htmlspecialchars($item['catatan'] ?? '') ?>">
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endforeach; ?>
                            
                            <div class="border-top pt-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">Total Belanja:</h5>
                                    <h4 class="text-danger mb-0">Rp <?= number_format($total, 0, ',', '.') ?></h4>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="<?= base_url('cart/clear') ?>" class="btn btn-outline-secondary">
                                        <i class="bi bi-trash me-2"></i>Kosongkan
                                    </a>
                                    <a href="<?= base_url() ?>" class="btn btn-outline-danger">
                                        <i class="bi bi-plus me-2"></i>Tambah Produk
                                    </a>
                                    <a href="<?= base_url('cart/checkout') ?>" class="btn btn-success">
                                        <i class="bi bi-credit-card me-2"></i>Checkout
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateCartNote(index, catatan) {
            fetch('<?= base_url('cart/update_note') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'index=' + index + '&catatan=' + encodeURIComponent(catatan)
            });
        }
    </script>
</body>
</html>