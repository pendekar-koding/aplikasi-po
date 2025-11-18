<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Toko - AlpayMart Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .dashboard-card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px);">
        <div class="container">
            <a class="navbar-brand text-white" href="<?= base_url('admin/dashboard') ?>">
                <i class="bi bi-shield-check me-2"></i>AlpayMart Admin
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white" href="<?= base_url('admin/dashboard') ?>">
                    <i class="bi bi-arrow-left me-1"></i>Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <div class="row">
            <!-- Form Register -->
            <div class="col-lg-5">
                <div class="card dashboard-card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Daftarkan Toko Baru</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($this->session->flashdata('success')): ?>
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger">
                                <i class="bi bi-exclamation-triangle me-2"></i><?= $this->session->flashdata('error') ?>
                            </div>
                        <?php endif; ?>

                        <?= form_open('register/toko') ?>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Toko</label>
                                <input type="text" name="nama" class="form-control" required placeholder="Contoh: Warung Pak Budi">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Username</label>
                                <input type="text" name="username" class="form-control" required placeholder="username_toko">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Password</label>
                                <input type="password" name="password" class="form-control" required placeholder="Password">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Alamat <small class="text-muted">(opsional)</small></label>
                                <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap toko (opsional)"></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nomor Telepon <small class="text-muted">(opsional)</small></label>
                                <input type="tel" name="telepon" class="form-control" placeholder="08xxxxxxxxxx (opsional)">
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-lg me-2"></i>Daftarkan Toko
                                </button>
                            </div>
                        <?= form_close() ?>
                    </div>
                </div>
            </div>

            <!-- List Toko -->
            <div class="col-lg-7">
                <div class="card dashboard-card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-shop me-2"></i>Daftar Toko Terdaftar</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if (empty($toko_list)): ?>
                            <div class="text-center py-4">
                                <i class="bi bi-shop text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3">Belum ada toko terdaftar</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Nama Toko</th>
                                            <th>Username</th>
                                            <th>Telepon</th>
                                            <th>Terdaftar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($toko_list as $toko): ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($toko['nama']) ?></strong>
                                                <?php if ($toko['alamat']): ?>
                                                    <br><small class="text-muted"><?= htmlspecialchars($toko['alamat']) ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td><code><?= htmlspecialchars($toko['username']) ?></code></td>
                                            <td><?= htmlspecialchars($toko['telepon']) ?></td>
                                            <td><?= date('d/m/Y', strtotime($toko['created_at'])) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>