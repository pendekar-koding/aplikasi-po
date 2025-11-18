# Aplikasi Pre-Order CodeIgniter 3

Aplikasi website untuk pre-order berbagai produk dari berbagai toko menggunakan CodeIgniter 3.

## Fitur Utama

### Customer (Tanpa Login)
- Melihat daftar produk dari berbagai toko
- Melihat detail produk dan varian
- Melakukan pre-order dengan input nama dan nomor HP
- Mendapat konfirmasi pesanan dengan ID unik

### Toko (Perlu Login)
- Login dengan username dan password
- Menambah produk dengan multiple varian
- Melihat daftar produk yang dijual
- Melihat pesanan masuk dari customer
- Integrasi WhatsApp untuk menghubungi customer

## Instalasi

1. **Setup Database**
   ```sql
   -- Import file database.sql ke MySQL
   -- Database akan dibuat dengan nama 'aplikasi_po'
   ```

2. **Konfigurasi CodeIgniter**
   - Database sudah dikonfigurasi untuk localhost
   - Base URL: `http://localhost/aplikasi-po/`
   - Autoload: database, session, url helper, form helper

3. **Demo Account Toko**
   - Username: `warung1` | Password: `123456`
   - Username: `toko_kue` | Password: `123456`

## Struktur Database

- **toko**: Data toko dan login
- **produk**: Produk yang dijual toko
- **varian**: Varian produk (nama, harga, stok)
- **pesanan**: Data pesanan customer
- **detail_pesanan**: Detail item yang dipesan
- **settings**: Pengaturan sistem (status PO, batch date)

## Status Pesanan

Sistem menggunakan 3 status pesanan:

### 1. **Pending** (Default)
- Status awal ketika customer membuat pesanan
- Pesanan menunggu konfirmasi dari toko
- Ditampilkan dengan badge kuning
- Customer sudah mendapat ID pesanan dan detail pembayaran

### 2. **Dikonfirmasi**
- Pesanan telah dikonfirmasi oleh toko
- Customer akan dihubungi toko via WhatsApp
- Ditampilkan dengan badge hijau
- Pesanan siap untuk diproses/disiapkan

### 3. **Dibatalkan**
- Pesanan dibatalkan (bisa oleh toko atau sistem)
- Ditampilkan dengan badge merah
- Alasan pembatalan bisa karena stok habis atau masalah lain

## Sistem Batch Management

- **Batch Date**: Tanggal pengambilan pesanan yang diset admin
- **Current Batch**: Batch aktif saat ini untuk pesanan baru
- **Filter Batch**: Admin dan toko dapat filter pesanan berdasarkan batch
- **Mandatory Setting**: Admin wajib set batch date sebelum buka PO

## Teknologi

- **CodeIgniter 3.1.13**
- **MySQL Database**
- **Bootstrap 5** untuk UI
- **Bootstrap Icons**
- **Google Fonts (Inter)**
- **Responsive Design**

## URL Routes

### Customer
- `/` - Halaman utama
- `/home/detail/{id}` - Detail produk
- `/home/pesan` - Proses pemesanan

### Toko
- `/toko/login` - Login toko
- `/toko/dashboard` - Dashboard toko
- `/toko/tambah_produk` - Tambah produk baru
- `/toko/logout` - Logout

## Cara Penggunaan

### Customer:
1. Buka halaman utama
2. Pilih produk yang diinginkan
3. Pilih varian dan jumlah
4. Input nama dan nomor HP
5. Klik "Pesan Sekarang"
6. Simpan ID pesanan untuk referensi

### Toko:
1. Login melalui `/toko/login`
2. Tambah produk baru dengan varian
3. Lihat pesanan masuk di dashboard
4. Filter pesanan berdasarkan batch date
5. Hubungi customer via WhatsApp untuk konfirmasi
6. Buka/tutup toko sesuai kebutuhan

### Admin:
1. Login dengan akun admin
2. Set tanggal batch untuk pengambilan pesanan
3. Buka/tutup sistem Pre-Order
4. Lihat semua pesanan dari semua toko
5. Filter dan export laporan pesanan
6. Daftarkan toko baru ke sistem

## Fitur CodeIgniter 3

- **MVC Architecture**
- **Active Record Database**
- **Form Helper & Validation**
- **Session Management**
- **URL Helper**
- **Autoload Configuration**