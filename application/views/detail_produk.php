<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($produk['nama']) ?> - PreOrder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #dc2626 0%, #fecaca 50%, #ffffff 100%); min-height: 100vh; }
        .variant-card { border: 2px solid #e5e7eb; border-radius: 12px; transition: border-color 0.3s ease; }
        .variant-card:hover { border-color: #dc2626; }
        .floating-total { position: sticky; bottom: 20px; z-index: 1000; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: rgba(220, 38, 38, 0.95); backdrop-filter: blur(10px); box-shadow: 0 2px 10px rgba(220, 38, 38, 0.3);">
        <div class="container">
            <a class="navbar-brand text-white" href="<?= base_url() ?>">
                <i class="bi bi-cart-check-fill me-2"></i>PreOrder
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white" href="<?= base_url() ?>">
                    <i class="bi bi-house me-1"></i>Beranda
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <a href="<?= base_url() ?>" class="btn btn-outline-light mb-4">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda
        </a>
        
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card border-0 shadow-lg" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <!-- Product Info -->
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-danger rounded-circle p-3 me-3">
                                <i class="bi bi-basket text-white fs-4"></i>
                            </div>
                            <div>
                                <h2 class="mb-1"><?= htmlspecialchars($produk['nama']) ?></h2>
                                <p class="text-muted mb-0">
                                    <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($produk['toko_nama']) ?>
                                </p>
                            </div>
                        </div>
                        
                        <p class="text-muted mb-4"><?= htmlspecialchars($produk['deskripsi']) ?></p>
                        
                        <div id="varian-section">
                            <!-- Variants Section -->
                            <h4 class="mb-3"><i class="bi bi-list-ul me-2"></i>Pilih Varian & Jumlah</h4>
                            
                            <?php foreach ($varian as $v): ?>
                            <div class="variant-card p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0 fw-bold"><?= htmlspecialchars($v['nama']) ?></h6>
                                    <div class="text-end">
                                        <?php $harga_final = $v['harga'] + $donasi_per_unit; ?>
                                        <span class="badge bg-danger fs-6">Rp <?= number_format($harga_final, 0, ',', '.') ?></span>
                                        <?php if ($donasi_per_unit > 0): ?>
                                            <br><small class="text-muted">Termasuk donasi Rp <?= number_format($donasi_per_unit, 0, ',', '.') ?></small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-success">
                                        <i class="bi bi-check-circle me-1"></i>Stok: <?= $v['stok'] ?> tersedia
                                    </small>
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="number" id="jumlah_<?= $v['id'] ?>" min="1" max="<?= $v['stok'] ?>" value="1" 
                                               class="form-control form-control-sm" style="width: 80px;">
                                        <button type="button" onclick="addToCart(<?= $v['id'] ?>)" class="btn btn-danger btn-sm">
                                            <i class="bi bi-cart-plus"></i> Tambah
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            
                        </div>
                        
                        <!-- Cart Button -->
                        <div class="text-center mt-4">
                            <a href="<?= base_url('cart/view') ?>" class="btn btn-success btn-lg">
                                <i class="bi bi-cart me-2"></i>Lihat Keranjang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function addToCart(varianId) {
            const jumlah = document.getElementById('jumlah_' + varianId).value;
            
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= base_url("cart/add") ?>';
            
            const varianInput = document.createElement('input');
            varianInput.type = 'hidden';
            varianInput.name = 'varian_id';
            varianInput.value = varianId;
            
            const jumlahInput = document.createElement('input');
            jumlahInput.type = 'hidden';
            jumlahInput.name = 'jumlah';
            jumlahInput.value = jumlah;
            
            form.appendChild(varianInput);
            form.appendChild(jumlahInput);
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>