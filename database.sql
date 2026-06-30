-- Create Database
CREATE DATABASE IF NOT EXISTS anti_gravity_cake;
USE anti_gravity_cake;

-- Table produk_cake
CREATE TABLE IF NOT EXISTS produk_cake (
    id_cake INT AUTO_INCREMENT PRIMARY KEY,
    nama_cake VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga DECIMAL(10, 2) NOT NULL,
    stok INT NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255)
);

-- Table pelanggan
CREATE TABLE IF NOT EXISTS pelanggan (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelanggan VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL
);

-- Table pemesanan
CREATE TABLE IF NOT EXISTS pemesanan (
    id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT NOT NULL,
    id_cake INT NOT NULL,
    jumlah INT NOT NULL,
    tanggal_pesan DATETIME DEFAULT CURRENT_TIMESTAMP,
    tanggal_pengambilan DATE NOT NULL,
    catatan TEXT,
    total_harga DECIMAL(12, 2) NOT NULL,
    status_pesanan VARCHAR(50) DEFAULT 'Menunggu Konfirmasi',
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_cake) REFERENCES produk_cake(id_cake) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Insert Dummy Data for produk_cake
INSERT INTO produk_cake (nama_cake, kategori, harga, stok, deskripsi, gambar) VALUES
('Classic Vanilla Anti-Gravity', 'Vanilla', 250000.00, 10, 'Kue vanilla lembut dengan desain melayang yang unik, dilapisi krim vanilla manis.', 'cake_vanilla.jpg'),
('Chocolate Choco-Falls', 'Cokelat', 300000.00, 5, 'Kue cokelat premium dengan air terjun permen cokelat yang seolah melawan gravitasi.', 'cake_chocolate.jpg'),
('Strawberry Magic', 'Buah', 275000.00, 8, 'Kue strawberry segar dengan desain cantik bernuansa pink pastel.', 'cake_strawberry.jpg');

-- Insert Dummy Data for pelanggan
INSERT INTO pelanggan (nama_pelanggan, no_hp, alamat) VALUES
('Budi Santoso', '081234567890', 'Jl. Merdeka No. 1, Jakarta'),
('Siti Aminah', '089876543210', 'Jl. Sudirman No. 45, Bandung');

-- Insert Dummy Data for pemesanan
INSERT INTO pemesanan (id_pelanggan, id_cake, jumlah, tanggal_pesan, tanggal_pengambilan, catatan, total_harga, status_pesanan) VALUES
(1, 1, 1, '2023-10-25 10:00:00', '2023-10-30', 'Tolong tambahkan tulisan Happy Birthday.', 250000.00, 'Selesai'),
(2, 2, 2, '2023-10-26 14:30:00', '2023-11-02', 'Jangan terlalu manis.', 600000.00, 'Diproses');
