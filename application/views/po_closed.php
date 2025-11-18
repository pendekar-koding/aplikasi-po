<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pre-Order Ditutup - AlpayMart</title>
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

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg text-center" style="border-radius: 15px;">
                    <div class="card-body p-5">
                        <!-- Lock Icon -->
                        <div class="mb-4">
                            <div class="bg-danger rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                <i class="bi bi-lock text-white" style="font-size: 3rem;"></i>
                            </div>
                        </div>
                        
                        <h2 class="text-danger mb-3">Pre-Order Ditutup</h2>
                        
                        <div class="mb-4">
                            <p class="text-muted mb-3">
                                <i class="bi bi-info-circle text-warning me-2"></i>
                                Maaf, saat ini layanan pre-order sedang ditutup sementara
                            </p>
                            <p class="text-muted mb-3">
                                <i class="bi bi-clock text-primary me-2"></i>
                                Silakan coba lagi nanti atau hubungi admin untuk informasi lebih lanjut
                            </p>
                        </div>
                        
                        <!-- Action Button -->
                        <div class="d-grid">
                            <a href="<?= base_url() ?>" class="btn btn-primary btn-lg">
                                <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>