<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($toko['nama']) ?> - AlpayMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #dc2626 0%, #fecaca 50%, #ffffff 100%); min-height: 100vh; }
        .product-card { transition: transform 0.3s ease; border: none; border-radius: 15px; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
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
                <a class="nav-link text-white position-relative" href="<?= base_url('cart/view') ?>">
                    <i class="bi bi-cart3 fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark" style="font-size: 0.7rem;">0</span>
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <!-- Toko Header -->
        <div class="card border-0 shadow-lg mb-4" style="border-radius: 15px;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="bg-danger rounded-circle p-3 me-4">
                        <i class="bi bi-shop text-white" style="font-size: 2rem;"></i>
                    </div>
                    <div>
                        <h2 class="mb-1"><?= htmlspecialchars($toko['nama']) ?></h2>
                        <?php if ($toko['alamat']): ?>
                        <p class="text-muted mb-1">
                            <i class="bi bi-geo-alt me-2"></i><?= htmlspecialchars($toko['alamat']) ?>
                        </p>
                        <?php endif; ?>
                        <?php if ($toko['telepon']): ?>
                        <p class="text-muted mb-0">
                            <i class="bi bi-telephone me-2"></i><?= htmlspecialchars($toko['telepon']) ?>
                        </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Produk -->
        <h4 class="mb-4">Menu Makanan</h4>
        <div class="row g-4">
            <?php foreach ($produk as $item): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card product-card h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-danger rounded-circle p-2 me-3">
                                <i class="bi bi-basket text-white"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-1"><?= htmlspecialchars($item['nama']) ?></h5>
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i><?= date('d/m/Y', strtotime($item['created_at'])) ?>
                                </small>
                            </div>
                        </div>
                        <p class="card-text text-muted flex-grow-1"><?= htmlspecialchars($item['deskripsi']) ?></p>
                        <a href="<?= base_url('home/detail/'.$item['id']) ?>" class="btn btn-danger">
                            <i class="bi bi-eye me-2"></i>Lihat Detail & Pesan
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>