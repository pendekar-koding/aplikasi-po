
CREATE TABLE toko (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    alamat TEXT,
    telepon VARCHAR(20),
    role ENUM('admin', 'toko') DEFAULT 'toko',
    status ENUM('buka', 'tutup') DEFAULT 'buka',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    toko_id INT NOT NULL,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (toko_id) REFERENCES toko(id)
);

CREATE TABLE varian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produk_id INT NOT NULL,
    nama VARCHAR(100) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    stok INT DEFAULT 0,
    FOREIGN KEY (produk_id) REFERENCES produk(id)
);

CREATE TABLE pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_customer VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'dibayar', 'dikonfirmasi', 'dibatalkan') DEFAULT 'pending',
    batch_date DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE detail_pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id INT NOT NULL,
    varian_id INT NOT NULL,
    jumlah INT NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    catatan TEXT NULL,
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id),
    FOREIGN KEY (varian_id) REFERENCES varian(id)
);

CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50) UNIQUE NOT NULL,
    setting_value VARCHAR(255) NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Data sample
INSERT INTO toko (nama, username, password, alamat, telepon, role, status) VALUES 
('Administrator', 'admin', MD5('admin123'), 'Kantor Pusat', '081234567888', 'admin', 'buka'),
('Warung Makan Sederhana', 'warung1', MD5('123456'), 'Jl. Merdeka No. 1', '081234567890', 'toko', 'buka'),
('Toko Kue Manis', 'toko_kue', MD5('123456'), 'Jl. Sudirman No. 15', '081234567891', 'toko', 'buka');

INSERT INTO produk (toko_id, nama, deskripsi) VALUES 
(2, 'Nasi Gudeg', 'Nasi gudeg khas Yogyakarta dengan lauk lengkap'),
(2, 'Soto Ayam', 'Soto ayam kuah bening dengan rempah pilihan'),
(3, 'Kue Lapis', 'Kue lapis legit premium'),
(3, 'Brownies', 'Brownies coklat lembut');

INSERT INTO varian (produk_id, nama, harga, stok) VALUES 
(1, 'Porsi Reguler', 15000, 50),
(1, 'Porsi Jumbo', 20000, 30),
(2, 'Porsi Reguler', 12000, 40),
(2, 'Porsi Jumbo', 17000, 25),
(3, 'Ukuran 20x20', 85000, 10),
(3, 'Ukuran 15x15', 65000, 15),
(4, 'Kotak Kecil', 25000, 20),
(4, 'Kotak Besar', 45000, 12);

INSERT INTO settings (setting_key, setting_value) VALUES 
('po_status', 'open'),
('current_batch_date', ''),
('admin_whatsapp', ''),
('donasi_per_unit', '0');
