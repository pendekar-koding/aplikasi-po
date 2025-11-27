<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - AlpayMart</title>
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

    <div class="container mt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg" style="border-radius: 15px;">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="bi bi-credit-card me-2"></i>Checkout Pesanan</h4>
                    </div>
                    <div class="card-body p-4">
                        <!-- Order Summary -->
                        <div class="mb-4">
                            <h6 class="mb-3">Ringkasan Pesanan:</h6>
                            <?php 
                            $grouped_cart = array();
                            foreach ($cart as $item) {
                                $grouped_cart[$item['toko_nama']][] = $item;
                            }
                            ?>
                            
                            <?php foreach ($grouped_cart as $toko_nama => $items): ?>
                            <div class="border rounded p-3 mb-3">
                                <h6 class="text-primary mb-2">
                                    <i class="bi bi-shop me-2"></i><?= htmlspecialchars($toko_nama) ?>
                                </h6>
                                <?php foreach ($items as $item): ?>
                                <div class="d-flex justify-content-between small">
                                    <span><?= htmlspecialchars($item['produk_nama']) ?> - <?= htmlspecialchars($item['varian_nama']) ?> (<?= $item['jumlah'] ?>x)</span>
                                    <span>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endforeach; ?>
                            
                            <div class="border-top pt-3">
                                <?php 
                                $total_donasi = 0;
                                foreach ($cart as $item) {
                                    if (isset($item['donasi'])) {
                                        $total_donasi += $item['donasi'] * $item['jumlah'];
                                    }
                                }
                                ?>
                                <?php if ($total_donasi > 0): ?>
                                <div class="d-flex justify-content-between text-muted small mb-2">
                                    <span><i class="bi bi-heart me-1"></i>Total Donasi:</span>
                                    <span>Rp <?= number_format($total_donasi, 0, ',', '.') ?></span>
                                </div>
                                <?php endif; ?>
                                <div class="d-flex justify-content-between">
                                    <h5>Total Pembayaran:</h5>
                                    <h5 class="text-success">Rp <?= number_format($total, 0, ',', '.') ?></h5>
                                </div>
                            </div>
                        </div>

                        <!-- Customer Form -->
                        <?= form_open('cart/checkout') ?>
                            <h6 class="mb-3">Data Pemesan:</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama lengkap">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Nomor HP/WhatsApp</label>
                                    <input type="tel" name="no_hp" class="form-control" required placeholder="08xxxxxxxxxx">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Metode Pembayaran <span class="text-danger">*</span></label>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-check border rounded p-3">
                                            <input class="form-check-input" type="radio" name="metode_pembayaran" id="cod" value="COD">
                                            <label class="form-check-label w-100" for="cod">
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-cash-coin text-success me-2" style="font-size: 1.5rem;"></i>
                                                    <div>
                                                        <strong>COD (Cash on Delivery)</strong>
                                                        <div class="small text-muted">Bayar saat pengambilan</div>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check border rounded p-3">
                                            <input class="form-check-input" type="radio" name="metode_pembayaran" id="qris" value="QRIS">
                                            <label class="form-check-label w-100" for="qris">
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-qr-code text-primary me-2" style="font-size: 1.5rem;"></i>
                                                    <div>
                                                        <strong>QRIS</strong>
                                                        <div class="small text-muted">Scan QR untuk bayar</div>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="<?= base_url('cart/view') ?>" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Kembali
                                </a>
                                <button type="submit" class="btn btn-success btn-lg" id="submitBtn">
                                    <i class="bi bi-credit-card me-2"></i>Lanjut ke Pembayaran
                                </button>
                            </div>
                        <?= form_close() ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Method Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modalBody">
                    <!-- Content will be filled by JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-success" id="confirmPayment">Konfirmasi Pesanan</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('submitBtn').addEventListener('click', function(e) {
            e.preventDefault();
            
            const form = document.querySelector('form');
            const nama = form.nama.value;
            const no_hp = form.no_hp.value;
            const metode = form.metode_pembayaran.value;
            
            if (!nama || !no_hp) {
                alert('Harap lengkapi nama dan nomor HP!');
                return;
            }
            
            if (!metode) {
                alert('Harap pilih metode pembayaran!');
                return;
            }
            
            // Show confirmation modal
            let modalContent = `
                <div class="text-start mb-3">
                    <h6><i class="bi bi-person me-2"></i>Data Customer:</h6>
                    <div class="small">
                        <strong>Nama:</strong> ${nama}<br>
                        <strong>No HP:</strong> ${no_hp}<br>
                        <strong>Metode Pembayaran:</strong> ${metode}
                    </div>
                </div>
                
                <div class="text-start mb-3">
                    <h6><i class="bi bi-cart me-2"></i>Detail Pesanan:</h6>
                    <div class="small">
                        <?php 
                        $grouped_cart = array();
                        foreach ($cart as $item) {
                            $grouped_cart[$item['toko_nama']][] = $item;
                        }
                        foreach ($grouped_cart as $toko_nama => $items): 
                        ?>
                        <div class="mb-2">
                            <strong class="text-primary"><?= htmlspecialchars($toko_nama) ?></strong>
                            <?php foreach ($items as $item): ?>
                            <div class="d-flex justify-content-between">
                                <span>• <?= htmlspecialchars($item['produk_nama']) ?> - <?= htmlspecialchars($item['varian_nama']) ?> (<?= $item['jumlah'] ?>x)</span>
                                <span>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endforeach; ?>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Total Pembayaran:</strong>
                            <strong class="text-success">Rp <?= number_format($total, 0, ',', '.') ?></strong>
                        </div>
                    </div>
                </div>
            `;
            
            if (metode === 'COD') {
                modalContent += `
                    <div class="text-center">
                        <i class="bi bi-cash-coin text-success" style="font-size: 2rem;"></i>
                        <h6 class="mt-2">Cash on Delivery (COD)</h6>
                        <div class="alert alert-info small">
                            <strong>Catatan:</strong> Siapkan uang pas sejumlah <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong>
                        </div>
                    </div>
                `;
            } else {
                modalContent += `
                    <div class="text-center">
                        <i class="bi bi-qr-code text-primary" style="font-size: 2rem;"></i>
                        <h6 class="mt-2">QRIS Payment</h6>
                        <div class="alert alert-warning small">
                            <strong>Penting:</strong> Lakukan pembayaran dalam 15 menit setelah pesanan dibuat.
                        </div>
                    </div>
                `;
            }
            
            document.getElementById('modalBody').innerHTML = modalContent;
            new bootstrap.Modal(document.getElementById('paymentModal')).show();
        });
        
        document.getElementById('confirmPayment').addEventListener('click', function() {
            document.querySelector('form').submit();
        });
    </script>
</body>
</html>