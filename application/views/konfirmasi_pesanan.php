<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - PreOrder</title>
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
                <i class="bi bi-cart-check-fill me-2"></i>PreOrder
            </a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card border-0 shadow-lg text-center" style="border-radius: 15px;">
                    <div class="card-body p-5">
                        <!-- Success Animation -->
                        <div class="mb-4">
                            <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="bi bi-check-lg text-white" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                        
                        <h2 class="text-success mb-3">Pesanan Berhasil!</h2>
                        
                        <!-- Order ID -->
                        <div class="alert alert-info d-flex align-items-center justify-content-center mb-4">
                            <i class="bi bi-receipt me-2"></i>
                            <strong>ID Pesanan: #<?= str_pad($pesanan_id, 6, '0', STR_PAD_LEFT) ?></strong>
                        </div>
                        
                        <!-- Info Text -->
                        <div class="mb-4">
                            <p class="text-muted mb-3">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                Pesanan Anda sedang diproses oleh toko
                            </p>
                            <p class="text-muted mb-3">
                                <i class="bi bi-whatsapp text-success me-2"></i>
                                Toko akan menghubungi Anda via WhatsApp untuk konfirmasi
                            </p>
                            <p class="text-muted">
                                <i class="bi bi-bookmark text-warning me-2"></i>
                                <strong>Simpan ID pesanan ini untuk referensi</strong>
                            </p>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                            <a href="<?= base_url() ?>" class="btn btn-primary">
                                <i class="bi bi-house me-2"></i>Kembali ke Beranda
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