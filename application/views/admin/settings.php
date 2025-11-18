<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #dc2626 0%, #fecaca 50%, #ffffff 100%); min-height: 100vh; }
        .dashboard-card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: rgba(220, 38, 38, 0.95);">
        <div class="container">
            <a class="navbar-brand text-white" href="<?= base_url('admin/dashboard') ?>">
                <i class="bi bi-shield-check me-2"></i>Admin Dashboard
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white" href="<?= base_url('admin/dashboard') ?>">
                    <i class="bi bi-arrow-left me-1"></i>Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= $this->session->flashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card dashboard-card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-gear me-2"></i>Pengaturan Sistem</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="bi bi-whatsapp me-2"></i>Nomor WhatsApp Admin
                                        </label>
                                        <input type="text" name="admin_whatsapp" class="form-control" 
                                               value="<?= htmlspecialchars($admin_whatsapp) ?>" 
                                               placeholder="08123456789">
                                        <div class="form-text">Nomor WhatsApp untuk konfirmasi pembayaran customer</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="bi bi-heart me-2"></i>Donasi per Unit (Rp)
                                        </label>
                                        <input type="number" name="donasi_per_unit" class="form-control" 
                                               value="<?= !empty($donasi_per_unit) ? htmlspecialchars($donasi_per_unit) : '0' ?>" 
                                               placeholder="0" min="0">
                                        <div class="form-text">Donasi yang ditambahkan ke setiap produk</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="alert alert-info">
                                <h6><i class="bi bi-info-circle me-2"></i>Informasi Donasi</h6>
                                <p class="mb-0 small">
                                    Donasi per unit akan ditambahkan ke harga setiap produk. 
                                    Contoh: Harga toko Rp 15.000 + Donasi Rp 1.000 = Harga customer Rp 16.000
                                </p>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-2"></i>Simpan Pengaturan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>