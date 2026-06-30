<?php
require_once 'config.php';

// Fetch all cakes
$sql = "SELECT * FROM produk_cake ORDER BY id_cake DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Cake - Anti-Gravity Cake</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <nav class="navbar">
            <div class="logo">Anti-Gravity Cake</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="cakes.php" class="active">Daftar Cake</a></li>
                <li><a href="order.php">Pesan Sekarang</a></li>
                <li><a href="admin/cakes_list.php">Admin Panel</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2 class="section-title">Koleksi Anti-Gravity Cake</h2>
        
        <div class="cake-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="cake-card">
                        <div class="cake-img-container">
                            <?php 
                                // Simple fallback if image is just text from dummy data
                                $img = 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?q=80&w=600&auto=format&fit=crop';
                            ?>
                            <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($row['nama_cake']); ?>">
                        </div>
                        <div class="cake-info">
                            <h3><?php echo htmlspecialchars($row['nama_cake']); ?></h3>
                            <div class="cake-price">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></div>
                            <p class="cake-desc"><?php echo htmlspecialchars($row['deskripsi']); ?></p>
                            <p style="font-size: 0.85rem; color: #888; margin-bottom: 1rem;">
                                Kategori: <?php echo htmlspecialchars($row['kategori']); ?> | Stok: <?php echo $row['stok']; ?>
                            </p>
                            <a href="order.php?id_cake=<?php echo $row['id_cake']; ?>" class="btn btn-primary" style="display: block; text-align: center;">Pesan Sekarang</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center; width: 100%;">Belum ada produk cake.</p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2023 Anti-Gravity Cake Online. Tugas Basis Data dan Pemrograman Web.</p>
    </footer>

</body>
</html>
