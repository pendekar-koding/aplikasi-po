<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🛒 AlpayMart - Platform Pre-Order Terpadu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #dc2626 0%, #fecaca 50%, #ffffff 100%); min-height: 100vh; display: flex; flex-direction: column; }
        .hero-section { background: rgba(220, 38, 38, 0.9); backdrop-filter: blur(10px); border-radius: 20px; margin-bottom: 2rem; box-shadow: 0 10px 30px rgba(220, 38, 38, 0.3); }
        .product-card { transition: transform 0.3s ease; border: none; border-radius: 15px; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .main-content { flex: 1; }
        footer { margin-top: auto; }
    </style>
</head>
<body>
    <div class="main-content">
        <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: rgba(220, 38, 38, 0.95); backdrop-filter: blur(10px); box-shadow: 0 2px 10px rgba(220, 38, 38, 0.3);">
        <div class="container">
            <a class="navbar-brand text-white" href="<?= base_url() ?>">
                <i class="bi bi-cart-check-fill me-2"></i>AlpayMart
            </a>
            
            <!-- Search Form -->
            <form class="d-flex mx-auto" method="GET" style="max-width: 400px;">
                <input class="form-control me-2" type="search" name="search" placeholder="Cari toko atau makanan..." value="<?= $this->input->get('search') ?>">
                <button class="btn btn-outline-light" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
            
            <!-- Catalog & Cart Buttons -->
            <div class="navbar-nav d-flex flex-row gap-2">
                <a class="nav-link text-white" href="<?= base_url('home/download_catalog') ?>" title="Download Katalog">
                    <i class="bi bi-file-earmark-arrow-down fs-5"></i>
                </a>
                <a class="nav-link text-white position-relative" href="<?= base_url('cart/view') ?>">
                    <i class="bi bi-cart3 fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark" id="cart-count" style="font-size: 0.7rem;">0</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="container mt-4">
        <div class="hero-section text-white text-center p-5">
            <h1 class="display-4 fw-bold mb-3">🍽️ AlpayMart</h1>
            <p class="lead">Platform pre-order terpadu - Pesan dari berbagai toko dalam satu keranjang</p>
            <p class="fw-bold text-white" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">✨ "Membeli sama dengan berdonasi" ✨</p>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="container mb-5">
        <?php if ($po_status == 'closed'): ?>
            <div class="text-center py-5">
                <div class="card border-0 shadow-lg" style="border-radius: 15px; background: rgba(255,255,255,0.95);">
                    <div class="card-body p-5">
                        <i class="bi bi-lock text-danger" style="font-size: 4rem;"></i>
                        <h3 class="text-danger mt-3">Pre-Order Ditutup</h3>
                        <p class="text-muted">Maaf, saat ini pre-order sedang ditutup. Silakan coba lagi nanti.</p>
                    </div>
                </div>
            </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($produk as $item): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card product-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-danger rounded-circle p-2 me-3">
                                <i class="bi bi-basket text-white"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="card-title mb-1"><?= htmlspecialchars($item['nama']) ?></h5>
                                <small class="text-muted">
                                    <i class="bi bi-shop me-1"></i><?= htmlspecialchars($item['toko_nama']) ?>
                                </small>
                            </div>
                        </div>
                        
                        <?php if (!empty($item['deskripsi'])): ?>
                        <p class="text-muted small mb-3"><?= htmlspecialchars(substr($item['deskripsi'], 0, 80)) ?><?= strlen($item['deskripsi']) > 80 ? '...' : '' ?></p>
                        <?php endif; ?>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-danger fw-bold">Mulai Rp <?= number_format($item['harga_terendah'] + $donasi_per_unit, 0, ',', '.') ?></span>
                                <br><small class="text-success">+Rp <?= number_format($donasi_per_unit, 0, ',', '.') ?> donasi</small>
                            </div>
                            <a href="<?= base_url('home/detail/'.$item['id']) ?>" class="btn btn-danger btn-sm">
                                <i class="bi bi-eye me-1"></i>Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
    </div>

    <!-- Footer -->
    <footer class="text-center text-white py-4" style="background: rgba(0,0,0,0.2);">
        <div class="container">
            <p class="mb-1">&copy; 2025 AlpayMart - Membeli sama dengan berdonasi</p>
            <small class="text-light">Platform pre-order yang mendukung UMKM lokal</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Update cart count from session
        fetch('<?= base_url("cart/count") ?>')
            .then(response => response.json())
            .then(data => {
                document.getElementById('cart-count').textContent = data.count;
                if (data.count > 0) {
                    document.getElementById('cart-count').style.display = 'inline';
                } else {
                    document.getElementById('cart-count').style.display = 'none';
                }
            });
    </script>
</body>
</html>
