-- Create Database
CREATE DATABASE IF NOT EXISTS anti_gravity_cake_simulasi;
USE anti_gravity_cake_simulasi;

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

-- Table audit_log (Untuk Simulasi Praktikum Soal Trigger)
CREATE TABLE IF NOT EXISTS audit_log (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    aksi VARCHAR(50) NOT NULL,
    tabel_target VARCHAR(50) NOT NULL,
    ref_key INT NOT NULL,
    kolom VARCHAR(50) NOT NULL,
    nilai_lama VARCHAR(255),
    nilai_baru VARCHAR(255),
    waktu_perubahan TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==========================================
-- INSERT DUMMY DATA UNTUK SIMULASI PRAKTIKUM
-- ==========================================

-- Insert Dummy Data for produk_cake (Tabel Master)
INSERT INTO produk_cake (nama_cake, kategori, harga, stok, deskripsi, gambar) VALUES
('Classic Vanilla Anti-Gravity', 'Vanilla', 250000.00, 10, 'Kue vanilla lembut dengan desain melayang yang unik, dilapisi krim vanilla manis.', 'cake_vanilla.jpg'),
('Chocolate Choco-Falls', 'Cokelat', 300000.00, 5, 'Kue cokelat premium dengan air terjun permen cokelat yang seolah melawan gravitasi.', 'cake_chocolate.jpg'),
('Strawberry Magic', 'Buah', 275000.00, 8, 'Kue strawberry segar dengan desain cantik bernuansa pink pastel.', 'cake_strawberry.jpg'),
('Matcha Floating Tea', 'Matcha', 290000.00, 4, 'Kue rasa matcha khas Jepang dengan dekorasi cangkir teh melayang.', 'cake_matcha.jpg'),
('Cheese Gravity Defying', 'Keju', 320000.00, 6, 'Kue keju panggang super lembut dengan garnish keju serut melimpah.', 'cake_cheese.jpg'),
('Red Velvet Levitating', 'Red Velvet', 310000.00, 7, 'Red Velvet klasik dengan krim keju lembut dan hiasan melayang yang elegan.', 'cake_redvelvet.jpg');

-- Insert Dummy Data for pelanggan (Tabel Master)
INSERT INTO pelanggan (nama_pelanggan, no_hp, alamat) VALUES
('Budi Santoso', '081234567890', 'Jl. Merdeka No. 1, Jakarta'),
('Siti Aminah', '089876543210', 'Jl. Sudirman No. 45, Bandung'),
('Rian Hidayat', '085712345678', 'Jl. Pemuda No. 12, Surabaya'),
('Dewi Lestari', '082198765432', 'Jl. Diponegoro No. 8, Yogyakarta'),
('Ahmad Fauzi', '081345678901', 'Jl. Gajah Mada No. 30, Semarang');

-- Insert Dummy Data for pemesanan (Tabel Transaksi / Junction)
INSERT INTO pemesanan (id_pelanggan, id_cake, jumlah, tanggal_pesan, tanggal_pengambilan, catatan, total_harga, status_pesanan) VALUES
(1, 1, 1, '2026-06-25 10:00:00', '2026-06-30', 'Tolong tambahkan tulisan Happy Birthday.', 250000.00, 'Selesai'),
(2, 2, 2, '2026-06-26 14:30:00', '2026-07-02', 'Jangan terlalu manis.', 600000.00, 'Diproses'),
(3, 3, 1, '2026-06-27 09:15:00', '2026-06-29', 'Pakai lilin angka 20.', 275000.00, 'Selesai'),
(4, 4, 1, '2026-06-28 16:00:00', '2026-07-03', 'Kirim sore hari jam 4.', 290000.00, 'Menunggu Konfirmasi'),
(5, 5, 2, '2026-06-28 11:20:00', '2026-07-01', 'Pisahkan pisau kuenya.', 640000.00, 'Diproses'),
(1, 6, 1, '2026-06-29 08:00:00', '2026-07-04', 'Kirim tepat waktu.', 310000.00, 'Menunggu Konfirmasi'),
(2, 3, 3, '2026-06-29 13:45:00', '2026-07-05', 'Acara keluarga besar.', 825000.00, 'Menunggu Konfirmasi'),
(3, 1, 2, '2026-06-30 15:10:00', '2026-07-06', 'Kue rasa vanilla extra cream.', 500000.00, 'Menunggu Konfirmasi');

-- ========================================================
-- IMPLEMENTASI TRGGER DAN STORED PROCEDURE (SOAL UAS 7 & 8)
-- ========================================================

-- 1. Stored Procedure untuk Update Stok Cake (Varian Soal 7)
DELIMITER //
CREATE PROCEDURE sp_update_stok_cake(
    IN p_id_cake INT,
    IN p_stok INT
)
BEGIN
    -- Validasi agar stok tidak bernilai negatif
    IF p_stok >= 0 THEN
        UPDATE produk_cake
        SET stok = p_stok
        WHERE id_cake = p_id_cake;
    END IF;
END //
DELIMITER ;

-- 2. Trigger untuk Mencatat Perubahan Stok Cake ke audit_log (Varian Soal 8)
DELIMITER //
CREATE TRIGGER trg_audit_stok_cake
AFTER UPDATE ON produk_cake
FOR EACH ROW
BEGIN
    -- Catat hanya jika nilai stok berubah
    IF NEW.stok <> OLD.stok THEN
        INSERT INTO audit_log (aksi, tabel_target, ref_key, kolom, nilai_lama, nilai_baru)
        VALUES ('UPDATE', 'produk_cake', NEW.id_cake, 'stok', CAST(OLD.stok AS CHAR), CAST(NEW.stok AS CHAR));
    END IF;
END //
DELIMITER ;
