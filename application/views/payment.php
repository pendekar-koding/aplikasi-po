<?php
function generateWhatsAppLink($admin_whatsapp, $pesanan_id, $pesanan_detail) {
    $message = "*KONFIRMASI PEMBAYARAN ALPAYMART*\n\n";
    $message .= "ID Pesanan: #" . str_pad($pesanan_id, 6, '0', STR_PAD_LEFT) . "\n";
    $message .= "Nama: " . $pesanan_detail[0]['nama_customer'] . "\n";
    $message .= "No HP: " . $pesanan_detail[0]['no_hp'] . "\n";
    $message .= "Total: Rp " . number_format($pesanan_detail[0]['total_harga'], 0, ',', '.') . "\n\n";
    
    $message .= "*DETAIL PESANAN:*\n";
    $grouped = array();
    foreach ($pesanan_detail as $item) {
        $grouped[$item['toko_nama']][] = $item;
    }
    
    foreach ($grouped as $toko => $items) {
        $message .= "\n📍 *" . $toko . "*\n";
        foreach ($items as $item) {
            $message .= "• " . $item['produk_nama'] . " - " . $item['varian_nama'] . "\n";
            $message .= "  " . $item['jumlah'] . "x Rp " . number_format($item['harga'], 0, ',', '.') . "\n";
            if (!empty($item['catatan'])) {
                $message .= "  💬 " . $item['catatan'] . "\n";
            }
        }
    }
    
    $message .= "\n✅ Saya sudah melakukan pembayaran untuk pesanan ini.\n";
    $message .= "Mohon konfirmasi dan proses pesanan saya.\n\n";
    $message .= "Terima kasih! 🙏";
    
    $phone = preg_replace('/[^0-9]/', '', $admin_whatsapp);
    if (substr($phone, 0, 1) == '0') {
        $phone = '62' . substr($phone, 1);
    }
    
    return 'https://wa.me/' . $phone . '?text=' . urlencode($message);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - AlpayMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .qr-container { background: white; padding: 20px; border-radius: 15px; text-align: center; }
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
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg" style="border-radius: 15px;">
                    <div class="card-header bg-warning text-dark text-center">
                        <h4 class="mb-0"><i class="bi bi-qr-code me-2"></i>Pembayaran</h4>
                    </div>
                    <div class="card-body p-4 text-center">
                        <!-- Success Icon -->
                        <div class="mb-4">
                            <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="bi bi-check-lg text-white" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                        
                        <h3 class="text-success mb-3">Pesanan Berhasil Dibuat!</h3>
                        
                        <!-- Order ID -->
                        <div class="alert alert-info mb-4">
                            <i class="bi bi-receipt me-2"></i>
                            <strong>ID Pesanan: #<?= str_pad($pesanan_id, 6, '0', STR_PAD_LEFT) ?></strong>
                        </div>

                        <!-- QR Code Section -->
                        <div class="qr-container mb-4">
                            <h5 class="mb-3">Scan QR Code untuk Pembayaran</h5>
                            <img src="<?= base_url('assets/images/qr-dummy.png') ?>" alt="QR Code Pembayaran" class="img-fluid" style="max-width: 200px;">
                            <p class="text-muted mt-3 small">
                                <i class="bi bi-info-circle me-1"></i>
                                QR Code ini adalah dummy untuk demo
                            </p>
                        </div>

                        <!-- Order Details -->
                        <?php if (!empty($pesanan_detail)): ?>
                        <div class="alert alert-light text-start mb-3">
                            <h6><i class="bi bi-list-ul me-2"></i>Detail Pesanan:</h6>
                            <div class="small">
                                <strong>Customer:</strong> <?= htmlspecialchars($pesanan_detail[0]['nama_customer']) ?><br>
                                <strong>No HP:</strong> <?= htmlspecialchars($pesanan_detail[0]['no_hp']) ?><br>
                                <?php 
                                $total_donasi = 0;
                                foreach ($pesanan_detail as $item) {
                                    $total_donasi += $donasi_per_unit * $item['jumlah'];
                                }
                                ?>
                                <?php if ($total_donasi > 0): ?>
                                    <strong>Total Donasi:</strong> Rp <?= number_format($total_donasi, 0, ',', '.') ?><br>
                                <?php endif; ?>
                                <strong>Total Pembayaran:</strong> Rp <?= number_format($pesanan_detail[0]['total_harga'], 0, ',', '.') ?>
                            </div>
                            <hr class="my-2">
                            <?php 
                            $grouped = array();
                            foreach ($pesanan_detail as $item) {
                                $grouped[$item['toko_nama']][] = $item;
                            }
                            foreach ($grouped as $toko => $items): 
                            ?>
                                <div class="mb-2">
                                    <strong class="text-primary"><?= htmlspecialchars($toko) ?></strong>
                                    <?php foreach ($items as $item): ?>
                                        <div class="small mb-1">
                                            <div class="d-flex justify-content-between">
                                                <span>• <?= htmlspecialchars($item['produk_nama']) ?> - <?= htmlspecialchars($item['varian_nama']) ?></span>
                                                <span><?= $item['jumlah'] ?>x Rp <?= number_format($item['harga'], 0, ',', '.') ?></span>
                                            </div>
                                            <?php if (!empty($item['catatan'])): ?>
                                                <div class="text-muted ms-3">
                                                    <i class="bi bi-chat-quote me-1"></i><?= htmlspecialchars($item['catatan']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>

                        <!-- Pickup Date Info -->
                        <?php if (!empty($batch_date)): ?>
                        <div class="alert alert-info text-start mb-3">
                            <h6><i class="bi bi-calendar-check me-2"></i>Informasi Pengambilan:</h6>
                            <p class="mb-0">Pesanan Anda dapat diambil pada tanggal: <strong><?= date('d/m/Y', strtotime($batch_date)) ?></strong></p>
                        </div>
                        <?php endif; ?>

                        <!-- Payment Instructions -->
                        <div class="alert alert-warning text-start">
                            <h6><i class="bi bi-exclamation-triangle me-2"></i>Instruksi Pembayaran:</h6>
                            <ol class="mb-0 small">
                                <li>Scan QR Code menggunakan aplikasi e-wallet</li>
                                <li>Pastikan nominal sesuai dengan total pesanan</li>
                                <li>Selesaikan pembayaran</li>
                                <li>Konfirmasi pembayaran pada admin Alpaymart</li>
                            </ol>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            <?php if (!empty($admin_whatsapp)): ?>
                            <a href="<?= generateWhatsAppLink($admin_whatsapp, $pesanan_id, $pesanan_detail) ?>" 
                               class="btn btn-success btn-lg" target="_blank">
                                <i class="bi bi-whatsapp me-2"></i>Konfirmasi Pembayaran via WhatsApp
                            </a>
                            <?php endif; ?>
                            <a href="<?= base_url() ?>" class="btn btn-primary">
                                <i class="bi bi-house me-2"></i>Kembali ke Beranda
                            </a>
                            <button class="btn btn-outline-secondary" onclick="saveAsImage()">
                                <i class="bi bi-image me-2"></i>Simpan sebagai Gambar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        function saveAsImage() {
            const element = document.querySelector('.card');
            html2canvas(element, {
                backgroundColor: '#ffffff',
                scale: 2
            }).then(canvas => {
                const link = document.createElement('a');
                link.download = 'pesanan-<?= str_pad($pesanan_id, 6, "0", STR_PAD_LEFT) ?>.png';
                link.href = canvas.toDataURL();
                link.click();
            });
        }
    </script>
</body>
</html>