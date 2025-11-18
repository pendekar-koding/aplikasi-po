-- Add payment status to existing database
ALTER TABLE pesanan MODIFY COLUMN status ENUM('pending', 'dibayar', 'dikonfirmasi', 'dibatalkan') DEFAULT 'pending';