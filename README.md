# Pemesanan Anti-Gravity Cake Online

Sistem Pemesanan Anti-Gravity Cake Online adalah aplikasi web CRUD berbasis PHP dan MySQL yang dibuat untuk memenuhi tugas mata kuliah Basis Data dan Pemrograman Web. Aplikasi ini dirancang menggunakan HTML, CSS murni (Vanilla), JavaScript, PHP (prosedural & OOP basic), dan MySQL. Desain website menggunakan tema pastel modern yang responsif.

## Fitur Utama
1. **Frontend (Publik)**
   - Halaman Home dengan banner dan informasi toko.
   - Halaman Katalog Cake (Daftar Cake).
   - Form Pemesanan dengan input data diri dan detail pesanan.
2. **Backend (Admin Panel)**
   - CRUD Produk Cake (Tambah, Lihat, Edit, Hapus).
   - CRUD Pesanan (Lihat, Detail, Edit Status, Hapus).

## Entity Relationship Diagram (ERD) & Struktur Tabel

```mermaid
erDiagram
    PELANGGAN ||--o{ PEMESANAN : "melakukan"
    PRODUK_CAKE ||--o{ PEMESANAN : "dipesan dalam"

    PELANGGAN {
        int id_pelanggan PK "Auto Increment"
        varchar nama_pelanggan
        varchar no_hp
        text alamat
    }

    PRODUK_CAKE {
        int id_cake PK "Auto Increment"
        varchar nama_cake
        varchar kategori
        decimal harga
        int stok
        text deskripsi
        varchar gambar
    }

    PEMESANAN {
        int id_pesanan PK "Auto Increment"
        int id_pelanggan FK
        int id_cake FK
        int jumlah
        datetime tanggal_pesan
        date tanggal_pengambilan
        text catatan
        decimal total_harga
        varchar status_pesanan
    }
```

### Penjelasan Relasi
- **Pelanggan ke Pemesanan (One-to-Many):** Satu pelanggan dapat melakukan banyak pemesanan, tetapi satu pemesanan hanya dimiliki oleh satu pelanggan. (Diwakili oleh `id_pelanggan` sebagai Foreign Key di tabel `pemesanan`).
- **Produk Cake ke Pemesanan (One-to-Many):** Satu jenis cake bisa dipesan dalam banyak transaksi pemesanan berbeda. Satu transaksi pemesanan pada sistem ini dibatasi untuk satu jenis produk cake untuk penyederhanaan CRUD. (Diwakili oleh `id_cake` sebagai Foreign Key di tabel `pemesanan`).

## Cara Instalasi & Menjalankan di XAMPP

1. **Persiapan:**
   - Pastikan Anda telah menginstal aplikasi **XAMPP**.
   - Pastikan **Apache** dan **MySQL** sudah berjalan di XAMPP Control Panel.

2. **Database:**
   - Buka browser dan akses `http://localhost/phpmyadmin/`.
   - Buat database baru dengan nama: `anti_gravity_cake` (atau cukup impor file SQL).
   - Klik menu **Import**, pilih file `database.sql` yang ada pada folder project ini, lalu klik **Go** / **Import**. File ini otomatis akan membuat database, tabel, dan data contoh (dummy data).

3. **Menjalankan Project:**
   - Pindahkan seluruh folder project ini (misal foldernya bernama `anti_gravity_cake`) ke dalam folder `htdocs` milik XAMPP (biasanya di `C:\xampp\htdocs\anti_gravity_cake`).
   - Buka browser dan ketikkan URL:
     `http://localhost/anti_gravity_cake/`
   - Website akan terbuka dan siap diuji coba.

4. **Akses Panel Admin:**
   - Untuk mengakses halaman admin / pengujian CRUD, Anda dapat mengklik tombol "Admin Panel" pada navigasi website, atau langsung ke URL:
     `http://localhost/anti_gravity_cake/admin/cakes_list.php`

## Buka di VS Code
- Jika ingin mengedit kode, buka aplikasi **Visual Studio Code**.
- Pilih menu **File > Open Folder**, lalu arahkan ke folder project ini.
- Konfigurasi koneksi database bisa dilihat dan diubah pada file `config.php`.

## Catatan Tambahan
Sistem ini dibuat **tanpa sistem login** pada panel admin sesuai desain awal untuk mempermudah Dosen/Penilai dalam melakukan pengujian fungsi CRUD secara langsung. Semua warna diatur dalam file `css/style.css` menggunakan variabel warna pastel.
