<?php
require_once 'config.php';

$message = '';
$selected_cake_id = isset($_GET['id_cake']) ? (int)$_GET['id_cake'] : 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $conn->real_escape_string($_POST['nama']);
    $no_hp = $conn->real_escape_string($_POST['no_hp']);
    $alamat = $conn->real_escape_string($_POST['alamat']);
    
    $id_cake = (int)$_POST['id_cake'];
    $jumlah = (int)$_POST['jumlah'];
    $tanggal_pengambilan = $conn->real_escape_string($_POST['tanggal_pengambilan']);
    $catatan = $conn->real_escape_string($_POST['catatan']);
    
    // Get cake price
    $price_query = $conn->query("SELECT harga FROM produk_cake WHERE id_cake = $id_cake");
    if ($price_query && $price_query->num_rows > 0) {
        $cake_row = $price_query->fetch_assoc();
        $total_harga = $cake_row['harga'] * $jumlah;
        
        // Transaction
        $conn->begin_transaction();
        
        try {
            // Insert Pelanggan
            $sql_pelanggan = "INSERT INTO pelanggan (nama_pelanggan, no_hp, alamat) VALUES ('$nama', '$no_hp', '$alamat')";
            $conn->query($sql_pelanggan);
            $id_pelanggan = $conn->insert_id;
            
            // Insert Pemesanan
            $sql_pesanan = "INSERT INTO pemesanan (id_pelanggan, id_cake, jumlah, tanggal_pengambilan, catatan, total_harga, status_pesanan) 
                            VALUES ($id_pelanggan, $id_cake, $jumlah, '$tanggal_pengambilan', '$catatan', $total_harga, 'Menunggu Konfirmasi')";
            $conn->query($sql_pesanan);
            
            $conn->commit();
            $message = "<div style='color: green; margin-bottom: 15px; padding: 10px; background: #e8f5e9; border-radius: 5px;'>Pesanan berhasil dibuat! Kami akan segera menghubungi Anda.</div>";
        } catch (Exception $e) {
            $conn->rollback();
            $message = "<div style='color: red; margin-bottom: 15px; padding: 10px; background: #ffebee; border-radius: 5px;'>Gagal membuat pesanan: " . $e->getMessage() . "</div>";
        }
    } else {
        $message = "<div style='color: red; margin-bottom: 15px; padding: 10px; background: #ffebee; border-radius: 5px;'>Kue tidak ditemukan.</div>";
    }
}

// Fetch cakes for dropdown
$cakes = $conn->query("SELECT id_cake, nama_cake, harga FROM produk_cake");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Cake - Anti-Gravity Cake</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <nav class="navbar">
            <div class="logo">Anti-Gravity Cake</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="cakes.php">Daftar Cake</a></li>
                <li><a href="order.php" class="active">Pesan Sekarang</a></li>
                <li><a href="admin/cakes_list.php">Admin Panel</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2 class="section-title">Form Pemesanan</h2>
        
        <div class="form-container">
            <?php echo $message; ?>
            
            <form action="order.php" method="POST">
                <h3 style="margin-bottom: 15px; color: var(--accent-color);">Data Diri</h3>
                
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="no_hp">Nomor HP (WA)</label>
                    <input type="text" id="no_hp" name="no_hp" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="alamat">Alamat Pengiriman/Penagihan</label>
                    <textarea id="alamat" name="alamat" class="form-control" required></textarea>
                </div>
                
                <h3 style="margin-bottom: 15px; margin-top: 30px; color: var(--accent-color);">Detail Pesanan</h3>
                
                <div class="form-group">
                    <label for="id_cake">Pilih Cake</label>
                    <select id="id_cake" name="id_cake" class="form-control" required>
                        <option value="">-- Pilih Cake --</option>
                        <?php while($c = $cakes->fetch_assoc()): ?>
                            <option value="<?php echo $c['id_cake']; ?>" <?php echo ($selected_cake_id == $c['id_cake']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($c['nama_cake']) . " - Rp " . number_format($c['harga'], 0, ',', '.'); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="jumlah">Jumlah</label>
                    <input type="number" id="jumlah" name="jumlah" class="form-control" min="1" value="1" required>
                </div>
                
                <div class="form-group">
                    <label for="tanggal_pengambilan">Tanggal Pengambilan</label>
                    <input type="date" id="tanggal_pengambilan" name="tanggal_pengambilan" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="catatan">Catatan Desain Khusus</label>
                    <textarea id="catatan" name="catatan" class="form-control" placeholder="Contoh: Tambah tulisan Happy Birthday Budi"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Kirim Pesanan</button>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; 2023 Anti-Gravity Cake Online. Tugas Basis Data dan Pemrograman Web.</p>
    </footer>

</body>
</html>
