# Panduan Praktik & Simulasi Database SQL II

Dokumen ini berisi panduan lengkap untuk melakukan simulasi dan latihan praktikum pemrograman SQL II menggunakan database latihan yang telah di-import ke server local MySQL (XAMPP). 

Terdapat dua database simulasi yang disiapkan untuk mengakomodasi seluruh soal ujian Anda:
1. **`akademik_simulasi`**: Digunakan untuk mensimulasikan **Soal 1 s.d. 9** (Materi dasar, JOIN, Aggregate, CASE, Subquery, Procedure, Trigger, Transaction).
2. **`anti_gravity_cake_simulasi`**: Digunakan untuk mensimulasikan **Soal 10 s.d. 14** (Struktur database, CRUD, Transaksi, dan integrasi dengan project cake Anda).

---

## 📂 Berkas Database & Konfigurasi
* **Script Database Akademik:** [database_akademik_simulasi.sql](file:///e:/KULIAH SMT4/SMT4/SQL%202/PROJECT%20SQL/database_akademik_simulasi.sql)
* **Script Database Cake Shop:** [database_simulasi.sql](file:///e:/KULIAH SMT4/SMT4/SQL%202/PROJECT%20SQL/database_simulasi.sql)
* **Koneksi PHP Project Utama:** [config.php](file:///e:/KULIAH SMT4/SMT4/SQL%202/PROJECT%20SQL/config.php)

---

## 🛠️ Cara Mengaktifkan & Menguji di phpMyAdmin
Kedua database di atas **sudah otomatis ter-import dan aktif** di MySQL lokal Anda. Jika sewaktu-waktu Anda ingin melakukan reset atau impor ulang:
1. Buka browser dan ketik: `http://localhost/phpmyadmin/`.
2. Klik tab **Import** di bagian atas.
3. Pilih salah satu file SQL di atas, lalu klik **Import / Go**.

---

## 📝 Panduan Query Praktik (Materi Soal 1 s.d 14)

Berikut adalah daftar kueri SQL yang bisa langsung Anda salin dan jalankan di tab **SQL** phpMyAdmin untuk belajar:

### PART A: Database Akademik (`USE akademik_simulasi;`)

Pastikan Anda memilih/menuliskan query `USE akademik_simulasi;` terlebih dahulu sebelum menjalankan query di bawah.

#### 1. DDL & DML Dasar (Soal 1 & 2)
```sql
-- Membuat tabel pemasok baru
CREATE TABLE pemasok (
    id_pemasok INT PRIMARY KEY AUTO_INCREMENT,
    nm_pemasok VARCHAR(150) NOT NULL,
    kota VARCHAR(50)
);

-- Mengisi dan menampilkan kategori
INSERT INTO kategori (nm_kategori) VALUES ('Elektronik'), ('Furniture'), ('ATK');
SELECT * FROM kategori;
```

#### 2. SELECT dengan JOIN (Soal 3)
Menampilkan data Mahasiswa beserta Program Studinya secara urut A-Z berdasarkan nama:
```sql
SELECT m.npm, m.nama, p.nmprodi
FROM mahasiswa m
INNER JOIN prodi p ON m.idprodi = p.idprodi
ORDER BY m.nama ASC;
```

#### 3. AGGREGATE & GROUP BY (Soal 4)
Menghitung jumlah mahasiswa per prodi yang memiliki lebih dari 5 mahasiswa:
```sql
SELECT idprodi, COUNT(*) AS jumlah_mahasiswa
FROM mahasiswa
GROUP BY idprodi
HAVING COUNT(*) > 5;
```

#### 4. KONDISIONAL CASE (Soal 5)
Mengelompokkan mahasiswa berdasarkan tahun masuk:
```sql
SELECT 
    npm, nama, thn_masuk,
    CASE 
        WHEN thn_masuk = 2020 THEN 'Lama'
        WHEN thn_masuk = 2021 THEN 'Menengah'
        WHEN thn_masuk IN (2022, 2023) THEN 'Baru'
        ELSE 'Lainnya'
    END AS angkatan
FROM mahasiswa;
```

#### 5. SUBQUERY (Soal 6)
Mencari mahasiswa yang IPK-nya di atas rata-rata:
```sql
SELECT npm, nama, ipk 
FROM mahasiswa 
WHERE ipk > (SELECT AVG(ipk) FROM mahasiswa);
```

#### 6. STORED PROCEDURE (Soal 7)
Memperbarui IPK mahasiswa secara aman (hanya jika IPK berada dalam rentang 0-4):
```sql
-- Panggil Stored Procedure sp_update_ipk untuk NIM Anda
CALL sp_update_ipk('24781017', 3.95);

-- Cek apakah IPK berhasil diubah
SELECT npm, nama, ipk FROM mahasiswa WHERE npm = '24781017';
```

#### 7. TRIGGER (Soal 8)
Mencatat perubahan IPK secara otomatis ke dalam tabel `audit_log`:
```sql
-- Jalankan update data IPK untuk memicu trigger
UPDATE mahasiswa SET ipk = 3.70 WHERE npm = '24781017';

-- Periksa isi tabel audit_log
SELECT * FROM audit_log;
```

---

### PART B: Database Cake Shop (`USE anti_gravity_cake_simulasi;`)

Gunakan database ini untuk berlatih query yang berhubungan langsung dengan project RND Anda.

#### 1. SUBQUERY Harga Cake (Soal 12)
Menampilkan cake dengan harga di atas rata-rata harga cake lainnya:
```sql
SELECT * FROM produk_cake
WHERE harga > (SELECT AVG(harga) FROM produk_cake);
```

#### 2. PENCARIAN LIKE (Soal 12)
Mencari cake yang namanya mengandung unsur "Chocolate":
```sql
SELECT * FROM produk_cake
WHERE nama_cake LIKE '%Chocolate%';
```

#### 3. TRANSAKSI UPDATE 2 TABEL (Soal 13)
Mensimulasikan pengurangan stok cake dan pembaruan status pesanan secara bersamaan:
```sql
BEGIN;
UPDATE produk_cake SET stok = stok - 1 WHERE id_cake = 1;
UPDATE pemesanan SET status_pesanan = 'Diproses' WHERE id_pesanan = 2;
COMMIT;
```

#### 4. TRIGGER STOK CAKE
Perubahan stok pada tabel `produk_cake` juga akan otomatis tercatat di `audit_log` database simulasi cake:
```sql
-- Pemicu trigger
UPDATE produk_cake SET stok = 15 WHERE id_cake = 1;

-- Cek log audit
SELECT * FROM audit_log;
```
