<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - PreOrder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .hero-section { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border-radius: 20px; margin-bottom: 2rem; }
        .dashboard-card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .variant-card { border: 2px solid #e5e7eb; border-radius: 12px; transition: border-color 0.3s ease; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px);">
        <div class="container">
            <a class="navbar-brand text-white" href="<?= base_url('toko/dashboard') ?>">
                <i class="bi bi-shop me-2"></i>Dashboard Toko
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white" href="<?= base_url('toko/dashboard') ?>">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <!-- Header -->
        <div class="hero-section text-white text-center p-4 mb-4">
            <h2 class="fw-bold mb-2">➕ Tambah Produk Baru</h2>
            <p class="mb-0">Tambahkan produk dengan berbagai varian</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card dashboard-card">
                    <div class="card-body p-4">
                        <?= form_open('toko/tambah_produk') ?>
                            <!-- Product Info -->
                            <div class="mb-4">
                                <h5 class="mb-3"><i class="bi bi-info-circle me-2"></i>Informasi Produk</h5>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Nama Produk</label>
                                    <input type="text" name="nama" class="form-control" required 
                                           placeholder="Contoh: Nasi Gudeg Special">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control" rows="3" 
                                              placeholder="Deskripsikan produk Anda..."></textarea>
                                </div>
                            </div>

                            <!-- Variants Section -->
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0"><i class="bi bi-tags me-2"></i>Varian Produk</h5>
                                    <button type="button" onclick="tambahVarian()" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-plus-lg me-1"></i>Tambah Varian
                                    </button>
                                </div>
                                
                                <div id="varian-container">
                                    <div class="variant-card p-3 mb-3">
                                        <div class="row g-3 align-items-end">
                                            <div class="col-md-4">
                                                <label class="form-label fw-bold">Nama Varian</label>
                                                <input type="text" name="varian_nama[]" class="form-control" 
                                                       placeholder="Porsi Reguler" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label fw-bold">Harga</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">Rp</span>
                                                    <input type="number" name="varian_harga[]" class="form-control" 
                                                           placeholder="15000" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label fw-bold">Stok</label>
                                                <input type="number" name="varian_stok[]" class="form-control" 
                                                       placeholder="50" required>
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" onclick="hapusVarian(this)" 
                                                        class="btn btn-outline-danger w-100">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="bi bi-check-lg me-2"></i>Simpan Produk
                                </button>
                            </div>
                        <?= form_close() ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function tambahVarian() {
            const container = document.getElementById('varian-container');
            const div = document.createElement('div');
            div.className = 'variant-card p-3 mb-3';
            div.innerHTML = `
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Nama Varian</label>
                        <input type="text" name="varian_nama[]" class="form-control" placeholder="Nama varian" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Harga</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="varian_harga[]" class="form-control" placeholder="0" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Stok</label>
                        <input type="number" name="varian_stok[]" class="form-control" placeholder="0" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" onclick="hapusVarian(this)" class="btn btn-outline-danger w-100">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            `;
            container.appendChild(div);
        }
        
        function hapusVarian(btn) {
            const container = document.getElementById('varian-container');
            if (container.children.length > 1) {
                btn.closest('.variant-card').remove();
            } else {
                alert('Minimal harus ada 1 varian produk!');
            }
        }
    </script>
</body>
</html>