<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Toko - PreOrder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #dc2626 0%, #fecaca 50%, #ffffff 100%); min-height: 100vh; }
        .login-container { min-height: 100vh; display: flex; align-items: center; }
        .login-card { backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.95); border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7">
                    <div class="card login-card border-0">
                        <div class="card-body p-5">
                            <!-- Header -->
                            <div class="text-center mb-4">
                                <div class="bg-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="bi bi-shop text-white fs-3"></i>
                                </div>
                                <h3 class="fw-bold">Login Toko</h3>
                                <p class="text-muted">Masuk untuk mengelola produk dan pesanan</p>
                            </div>
                            
                            <!-- Demo Info -->
                            <div class="alert alert-info d-flex align-items-start mb-4">
                                <i class="bi bi-info-circle me-2 mt-1"></i>
                                <div>
                                    <strong>Demo Account:</strong><br>
                                    <small>
                                        <strong>Admin:</strong> <code>admin</code> | <code>admin123</code><br>
                                        <strong>Toko:</strong> <code>warung1</code> | <code>123456</code><br>
                                        <strong>Toko:</strong> <code>toko_kue</code> | <code>123456</code>
                                    </small>
                                </div>
                            </div>
                            
                            <!-- Error Message -->
                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger d-flex align-items-center mb-4">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <?= $error ?>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Login Form -->
                            <?= form_open('toko/login') ?>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-person me-2"></i>Username
                                    </label>
                                    <input type="text" name="username" class="form-control form-control-lg" required placeholder="Masukkan username">
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-lock me-2"></i>Password
                                    </label>
                                    <input type="password" name="password" class="form-control form-control-lg" required placeholder="Masukkan password">
                                </div>
                                
                                <div class="d-grid mb-3">
                                    <button type="submit" class="btn btn-danger btn-lg">
                                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                                    </button>
                                </div>
                            <?= form_close() ?>
                            
                            <!-- Back Link -->
                            <div class="text-center">
                                <a href="<?= base_url() ?>" class="text-decoration-none">
                                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>