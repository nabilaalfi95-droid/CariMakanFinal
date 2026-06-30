<?php
require_once '../config.php';

$message = '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_pesanan = (int)$_POST['id_pesanan'];
    $status_pesanan = $conn->real_escape_string($_POST['status_pesanan']);
    
    $sql = "UPDATE pemesanan SET status_pesanan='$status_pesanan' WHERE id_pesanan=$id_pesanan";
            
    if ($conn->query($sql) === TRUE) {
        header("Location: orders_list.php");
        exit();
    } else {
        $message = "<div style='color: red; margin-bottom: 15px;'>Error: " . $conn->error . "</div>";
    }
} else {
    $sql = "SELECT p.*, pel.nama_pelanggan, pel.no_hp, pel.alamat, c.nama_cake, c.harga 
            FROM pemesanan p
            JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan
            JOIN produk_cake c ON p.id_cake = c.id_cake
            WHERE p.id_pesanan = $id";
    $result = $conn->query($sql);
    if ($result->num_rows == 0) {
        die("Data tidak ditemukan.");
    }
    $row = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail & Edit Pesanan</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-nav { background-color: #333; padding: 1rem; }
        .admin-nav a { color: white; margin-right: 15px; }
        .detail-box { background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="admin-nav">
        <div class="container" style="padding: 0; display: flex; justify-content: space-between;">
            <span style="color: white; font-weight: bold;">Admin Panel</span>
            <div>
                <a href="orders_list.php" style="color: var(--primary-color);">Kembali ke Daftar Pesanan</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2 class="section-title">Detail & Update Status Pesanan #<?php echo $row['id_pesanan']; ?></h2>
        
        <div class="form-container">
            <?php echo $message; ?>
            
            <div class="detail-box">
                <h4 style="margin-bottom: 10px; color: var(--accent-color);">Informasi Pelanggan</h4>
                <p><strong>Nama:</strong> <?php echo htmlspecialchars($row['nama_pelanggan']); ?></p>
                <p><strong>No HP:</strong> <?php echo htmlspecialchars($row['no_hp']); ?></p>
                <p><strong>Alamat:</strong> <?php echo htmlspecialchars($row['alamat']); ?></p>
            </div>
            
            <div class="detail-box">
                <h4 style="margin-bottom: 10px; color: var(--accent-color);">Detail Order</h4>
                <p><strong>Produk:</strong> <?php echo htmlspecialchars($row['nama_cake']); ?></p>
                <p><strong>Jumlah:</strong> <?php echo $row['jumlah']; ?> pcs</p>
                <p><strong>Tanggal Pesan:</strong> <?php echo $row['tanggal_pesan']; ?></p>
                <p><strong>Tgl Pengambilan:</strong> <?php echo $row['tanggal_pengambilan']; ?></p>
                <p><strong>Catatan:</strong> <?php echo htmlspecialchars($row['catatan']); ?></p>
                <p><strong>Total Harga:</strong> Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></p>
            </div>

            <form action="order_edit.php" method="POST">
                <input type="hidden" name="id_pesanan" value="<?php echo $row['id_pesanan']; ?>">
                <div class="form-group">
                    <label>Update Status Pesanan</label>
                    <select name="status_pesanan" class="form-control" required>
                        <option value="Menunggu Konfirmasi" <?php echo ($row['status_pesanan'] == 'Menunggu Konfirmasi') ? 'selected' : ''; ?>>Menunggu Konfirmasi</option>
                        <option value="Diproses" <?php echo ($row['status_pesanan'] == 'Diproses') ? 'selected' : ''; ?>>Diproses</option>
                        <option value="Selesai" <?php echo ($row['status_pesanan'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                        <option value="Batal" <?php echo ($row['status_pesanan'] == 'Batal') ? 'selected' : ''; ?>>Batal</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Update Status</button>
            </form>
        </div>
    </div>
</body>
</html>
