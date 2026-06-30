<?php
require_once '../config.php';

$sql = "SELECT p.id_pesanan, pel.nama_pelanggan, c.nama_cake, p.jumlah, p.tanggal_pengambilan, p.total_harga, p.status_pesanan 
        FROM pemesanan p
        JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan
        JOIN produk_cake c ON p.id_cake = c.id_cake
        ORDER BY p.tanggal_pesan DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Data Pesanan</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-nav { background-color: #333; padding: 1rem; }
        .admin-nav a { color: white; margin-right: 15px; }
        .admin-nav a.active { font-weight: bold; color: var(--primary-color); }
        .action-btn { padding: 5px 10px; border-radius: 5px; font-size: 0.9rem; margin-right: 5px; display: inline-block; }
        .btn-edit { background: #4CAF50; color: white; }
        .btn-delete { background: #f44336; color: white; }
        .status-badge { padding: 3px 8px; border-radius: 20px; font-size: 0.8rem; color: white; font-weight: bold; }
        .bg-pending { background-color: #ff9800; }
        .bg-process { background-color: #2196F3; }
        .bg-success { background-color: #4CAF50; }
        .bg-cancel { background-color: #f44336; }
    </style>
</head>
<body>

    <div class="admin-nav">
        <div class="container" style="padding: 0; display: flex; justify-content: space-between;">
            <span style="color: white; font-weight: bold;">Admin Panel</span>
            <div>
                <a href="cakes_list.php">Data Cake</a>
                <a href="orders_list.php" class="active">Data Pesanan</a>
                <a href="../index.php">Lihat Website</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2 class="section-title" style="text-align: left; margin-bottom: 20px;">Kelola Data Pesanan</h2>
        
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Cake</th>
                        <th>Jml</th>
                        <th>Tgl Pengambilan</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): 
                            $badge_class = 'bg-pending';
                            if ($row['status_pesanan'] == 'Diproses') $badge_class = 'bg-process';
                            else if ($row['status_pesanan'] == 'Selesai') $badge_class = 'bg-success';
                            else if ($row['status_pesanan'] == 'Batal') $badge_class = 'bg-cancel';
                        ?>
                            <tr>
                                <td>#<?php echo $row['id_pesanan']; ?></td>
                                <td><?php echo htmlspecialchars($row['nama_pelanggan']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_cake']); ?></td>
                                <td><?php echo $row['jumlah']; ?></td>
                                <td><?php echo $row['tanggal_pengambilan']; ?></td>
                                <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                <td><span class="status-badge <?php echo $badge_class; ?>"><?php echo htmlspecialchars($row['status_pesanan']); ?></span></td>
                                <td>
                                    <a href="order_edit.php?id=<?php echo $row['id_pesanan']; ?>" class="action-btn btn-edit">Detail & Edit</a>
                                    <a href="order_delete.php?id=<?php echo $row['id_pesanan']; ?>" class="action-btn btn-delete" onclick="return confirm('Yakin ingin menghapus pesanan ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="8" style="text-align: center;">Tidak ada data pesanan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
