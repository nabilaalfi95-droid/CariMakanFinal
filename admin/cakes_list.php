<?php
require_once '../config.php';

$sql = "SELECT * FROM produk_cake ORDER BY id_cake DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Data Cake</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-nav { background-color: #333; padding: 1rem; }
        .admin-nav a { color: white; margin-right: 15px; }
        .admin-nav a.active { font-weight: bold; color: var(--primary-color); }
        .action-btn { padding: 5px 10px; border-radius: 5px; font-size: 0.9rem; margin-right: 5px; display: inline-block; }
        .btn-edit { background: #4CAF50; color: white; }
        .btn-delete { background: #f44336; color: white; }
    </style>
</head>
<body>

    <div class="admin-nav">
        <div class="container" style="padding: 0; display: flex; justify-content: space-between;">
            <span style="color: white; font-weight: bold;">Admin Panel</span>
            <div>
                <a href="cakes_list.php" class="active">Data Cake</a>
                <a href="orders_list.php">Data Pesanan</a>
                <a href="../index.php">Lihat Website</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 class="section-title" style="margin-bottom: 0;">Kelola Data Cake</h2>
            <a href="cake_add.php" class="btn btn-primary">+ Tambah Cake Baru</a>
        </div>
        
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Cake</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id_cake']; ?></td>
                                <td><?php echo htmlspecialchars($row['nama_cake']); ?></td>
                                <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                                <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td><?php echo $row['stok']; ?></td>
                                <td>
                                    <a href="cake_edit.php?id=<?php echo $row['id_cake']; ?>" class="action-btn btn-edit">Edit</a>
                                    <a href="cake_delete.php?id=<?php echo $row['id_cake']; ?>" class="action-btn btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align: center;">Tidak ada data.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
